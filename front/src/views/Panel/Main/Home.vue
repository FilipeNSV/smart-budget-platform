<template>
  <div class="space-y-4">
    <PageHeader
      title="Dashboard"
      description="Acompanhe os principais indicadores do ambiente demo."
      :badge="headerBadge"
    />

    <ErrorState
      v-if="error"
      title="Nao foi possivel carregar o dashboard."
      :message="error"
    >
      <template #actions>
        <Button variant="secondary" label="Tentar novamente" icon="rotate" size="sm" @click="fetchDashboard" />
      </template>
    </ErrorState>

    <template v-else>
      <ListCard title="Filtro" subtitle="Selecione o periodo ou a categoria para analisar os dados.">
        <template #actions>
          <Button variant="secondary" label="Atualizar" icon="rotate" size="sm" :loading="isLoading" @click="fetchDashboard" />
        </template>

        <template #filters>
          <div class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
            <FiltersGenerator v-if="filtersSchema" :schema="filtersSchema" v-model="filters" />

            <div class="flex gap-2">
              <Button variant="primary" label="Aplicar filtros" icon="magnifying-glass" size="sm" :loading="isLoading" @click="applyFilters" />
              <Button variant="secondary" label="Limpar" icon="broom" size="sm" :disabled="isLoading" @click="resetFilters" />
            </div>
          </div>
        </template>
      </ListCard>

      <LoadingCard v-if="isLoading" :lines="10" />

      <template v-else>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
          <KpiCard
            v-for="item in topKpis"
            :key="item.key"
            :label="item.label"
            :value="item.value"
            :type="item.type || 'text'"
            :description="item.description || ''"
            :icon="resolveKpiIcon(item.key)"
            :tone="resolveKpiTone(item.key)"
          />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
          <KpiCard
            v-for="item in financialKpis"
            :key="item.key"
            :label="item.label"
            :value="item.value"
            :type="item.type || 'text'"
            :description="item.description || ''"
            :icon="resolveKpiIcon(item.key)"
            :tone="resolveKpiTone(item.key)"
          />
        </div>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
          <ChartCard
            v-for="chart in primaryCharts"
            :key="chart.key"
            :title="chart.label"
            :subtitle="resolveChartSubtitle(chart.key)"
            :type="chart.type"
            :data="chart.data"
            :valueType="resolveChartValueType(chart.key)"
            :height="300"
          />
        </div>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
          <ChartCard
            v-if="charts.budgets_by_budget_type"
            :title="charts.budgets_by_budget_type.label"
            :subtitle="resolveChartSubtitle('budgets_by_budget_type')"
            :type="charts.budgets_by_budget_type.type"
            :data="charts.budgets_by_budget_type.data"
            :valueType="resolveChartValueType('budgets_by_budget_type')"
            :height="320"
          />

          <HorizontalRankingCard
            v-if="charts.budgets_by_project"
            :title="charts.budgets_by_project.label"
            :subtitle="resolveChartSubtitle('budgets_by_project')"
            :items="(charts.budgets_by_project.data || []).slice(0, 6)"
            valueType="number"
          />
        </div>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
          <RankingCard
            v-if="rankings.top_projects"
            :title="rankings.top_projects.label"
            subtitle="Projetos com maior valor acumulado."
            :headers="rankings.top_projects.headers || []"
            :rows="rankings.top_projects.rows || []"
          />

          <RankingCard
            v-if="rankings.top_budgets"
            :title="rankings.top_budgets.label"
            subtitle="Estimativas com maior valor final."
            :headers="rankings.top_budgets.headers || []"
            :rows="rankings.top_budgets.rows || []"
          />
        </div>
      </template>
    </template>
  </div>

  <div class="h-14" />
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import Swal from "sweetalert2";

import { indexDashboard } from "@/api/dashboard";

import KpiCard from "@/components/elements/dashboard/KpiCard.vue";
import ChartCard from "@/components/elements/dashboard/ChartCard.vue";
import RankingCard from "@/components/elements/dashboard/RankingCard.vue";
import HorizontalRankingCard from "@/components/elements/dashboard/HorizontalRankingCard.vue";

const isLoading = ref(false);
const error = ref(null);
const filtersSchema = ref(null);
const filters = ref({
  start_date: "",
  end_date: "",
  budget_type: "",
});

const kpis = ref([]);
const charts = ref({});
const rankings = ref({});

const headerBadge = computed(() => {
  if (isLoading.value) return { text: "Carregando", tone: "info" };
  if (error.value) return { text: "Erro", tone: "danger" };
  return { text: "Visao geral", tone: "neutral" };
});

const topKpis = computed(() =>
  kpis.value.filter((item) =>
    ["users_total", "clients_total", "projects_total", "budgets_total", "budgets_total_amount"].includes(item.key)
  )
);

const financialKpis = computed(() =>
  kpis.value.filter((item) =>
    ["average_ticket", "average_price_per_square_meter", "average_cost_per_square_meter", "average_margin"].includes(item.key)
  )
);

const primaryCharts = computed(() => {
  const items = Object.entries(charts.value || {}).map(([key, value]) => ({ key, ...value }));
  return items.filter((item) => ["budgets_per_month", "budget_amount_per_month"].includes(item.key));
});

async function fetchDashboard() {
  isLoading.value = true;
  error.value = null;

  try {
    const response = await indexDashboard(sanitizeFilters(filters.value));

    filtersSchema.value = response?.fields?.filters ?? null;
    kpis.value = Array.isArray(response?.result?.kpis) ? response.result.kpis : [];
    charts.value = response?.result?.charts ?? {};
    rankings.value = response?.result?.rankings ?? {};
    filters.value = {
      start_date: response?.result?.filters?.start_date || "",
      end_date: response?.result?.filters?.end_date || "",
      budget_type: response?.result?.filters?.budget_type || "",
    };
  } catch (err) {
    console.error("Erro ao carregar dashboard:", err);
    error.value = "Erro ao carregar os dados do dashboard.";
  } finally {
    isLoading.value = false;
  }
}

async function applyFilters() {
  if (
    filters.value.start_date &&
    filters.value.end_date &&
    filters.value.start_date > filters.value.end_date
  ) {
    await Swal.fire({
      icon: "warning",
      title: "Periodo invalido",
      text: "A data final deve ser maior ou igual a data inicial.",
      confirmButtonText: "Ok",
    });

    return;
  }

  await fetchDashboard();
}

async function resetFilters() {
  filters.value = {
    start_date: "",
    end_date: "",
    budget_type: "",
  };

  await fetchDashboard();
}

function sanitizeFilters(rawFilters) {
  const payload = {
    start_date: rawFilters.start_date || undefined,
    end_date: rawFilters.end_date || undefined,
    budget_type: rawFilters.budget_type || undefined,
  };

  Object.keys(payload).forEach((key) => {
    if (payload[key] === undefined || payload[key] === "") {
      delete payload[key];
    }
  });

  return payload;
}

function resolveKpiIcon(key) {
  const map = {
    users_total: "fa-users",
    clients_total: "fa-user-tie",
    projects_total: "fa-folder-open",
    budgets_total: "fa-file-invoice-dollar",
    budgets_total_amount: "fa-sack-dollar",
    average_ticket: "fa-receipt",
    average_price_per_square_meter: "fa-ruler-combined",
    average_cost_per_square_meter: "fa-calculator",
    average_margin: "fa-chart-line",
  };

  return map[key] || "fa-chart-column";
}

function resolveKpiTone(key) {
  const map = {
    users_total: "blue",
    clients_total: "purple",
    projects_total: "yellow",
    budgets_total: "blue",
    budgets_total_amount: "green",
    average_ticket: "yellow",
    average_price_per_square_meter: "purple",
    average_cost_per_square_meter: "red",
    average_margin: "green",
  };

  return map[key] || "blue";
}

function resolveChartValueType(key) {
  return key === "budget_amount_per_month" ? "currency" : "number";
}

function resolveChartSubtitle(key) {
  const map = {
    budgets_per_month: "Evolucao da quantidade de estimativas ao longo do tempo.",
    budget_amount_per_month: "Evolucao do valor total estimado por mes.",
    budgets_by_budget_type: "Distribuicao das estimativas por categoria.",
    budgets_by_project: "Projetos com maior volume de estimativas.",
  };

  return map[key] || "";
}

onMounted(fetchDashboard);
</script>
