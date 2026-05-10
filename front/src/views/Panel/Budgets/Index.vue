<template>
  <div class="space-y-4">
    <PageHeader
      title="Estimativas"
      description="Gerencie as estimativas cadastradas no ambiente demo."
      :badge="headerBadge"
    />

    <ErrorState
      v-if="error"
      title="Nao foi possivel carregar as estimativas."
      :message="error"
    >
      <template #actions>
        <Button variant="danger" label="Tentar novamente" size="sm" @click="reload" />
      </template>
    </ErrorState>

    <ListCard
      v-else
      title="Listagem"
      subtitle="Busque, filtre e gerencie as estimativas cadastradas."
    >
      <template #actions>
        <Button v-if="actions.can_create" variant="primary" label="Nova Estimativa" icon="plus" size="sm" @click="goToCreate" />
        <Button variant="secondary" label="Atualizar" icon="rotate" size="sm" :loading="isLoading" @click="reload" />
      </template>

      <template #filters>
        <div class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
          <FiltersGenerator v-if="filtersSchema" :schema="filtersSchema" v-model="filters" />

          <div class="flex gap-2">
            <Button variant="primary" label="Buscar" icon="magnifying-glass" size="sm" :loading="isLoading" @click="applyFilters" />
            <Button variant="secondary" label="Limpar" icon="broom" size="sm" :disabled="isLoading" @click="resetFilters" />
          </div>
        </div>
      </template>

      <LoadingCard v-if="isLoading" :lines="6" />

      <EmptyState
        v-else-if="rows.length === 0"
        title="Nenhuma estimativa encontrada"
        message="Ajuste os filtros ou cadastre uma nova estimativa."
      >
        <template #actions>
          <Button v-if="actions.can_create" action="create" variant="primary" label="Nova Estimativa" icon="plus" size="sm" @click="goToCreate" />
        </template>
      </EmptyState>

      <div v-else class="rounded-2xl border border-gray-200 overflow-hidden">
        <Table :headers="headers" :rows="rows" :table-actions="tableActions" />
      </div>

      <template #footer>
        <Pagination
          :currentPage="currentPage"
          :totalPages="totalPages"
          :totalCount="totalCount"
          @update:page="setPage"
        />
      </template>
    </ListCard>
  </div>
</template>

<script setup>
import { computed, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import Swal from "sweetalert2";

import { deleteBudget, indexBudgets } from "@/api/budgets";

const route = useRoute();
const router = useRouter();

const rows = ref([]);
const headers = ref([]);
const isLoading = ref(false);
const error = ref(null);
const filtersSchema = ref(null);
const canEditMap = ref({});
const totalPages = ref(1);
const totalCount = ref(0);

const currentPage = computed(() => Number(route.query.page) || 1);
const itemsPerPage = computed(() => Number(route.query.limit) || 10);

const actions = ref({
  can_create: false,
  can_index: false,
  can_show: false,
  can_edit: false,
  can_delete: false,
});

const filters = ref({
  project: route.query.project || "",
  status: route.query.status || "",
  created_at: route.query.created_at || "",
});

const headerBadge = computed(() => {
  if (isLoading.value) return { text: "Carregando", tone: "info" };
  if (error.value) return { text: "Erro", tone: "danger" };
  return { text: `${totalCount.value} registros`, tone: "neutral" };
});

function buildQuery(overrides = {}) {
  const page = overrides.page ?? currentPage.value;
  const limit = overrides.limit ?? itemsPerPage.value;
  const query = {
    page,
    limit,
    project: filters.value.project || undefined,
    status: filters.value.status || undefined,
    created_at: filters.value.created_at || undefined,
  };

  Object.keys(query).forEach((key) => query[key] === undefined && delete query[key]);

  return query;
}

watch(
  () => route.query,
  async () => {
    filters.value = {
      project: route.query.project || "",
      status: route.query.status || "",
      created_at: route.query.created_at || "",
    };

    await fetchBudgets();
  },
  { immediate: true }
);

async function fetchBudgets() {
  isLoading.value = true;
  error.value = null;

  try {
    const response = await indexBudgets({ ...route.query });

    headers.value = Array.isArray(response?.fields?.table?.headers)
      ? response.fields.table.headers
      : [];
    rows.value = Array.isArray(response?.result?.table?.rows)
      ? response.result.table.rows
      : [];
    canEditMap.value = response?.result?.table?.can_edit ?? {};
    filtersSchema.value = response?.fields?.filters ?? null;
    totalCount.value = Number(response?.count || 0);
    totalPages.value = totalCount.value > 0 ? Math.ceil(totalCount.value / itemsPerPage.value) : 1;
    actions.value = response?.metadata?.actions ?? actions.value;
  } catch (err) {
    error.value = "Erro ao carregar estimativas.";
    console.error(err);
  } finally {
    isLoading.value = false;
  }
}

function goToCreate() {
  router.push({ name: "BudgetCreate" });
}

function applyFilters() {
  router.replace({ query: buildQuery({ page: 1 }) });
}

function resetFilters() {
  filters.value = {
    project: "",
    status: "",
    created_at: "",
  };

  router.replace({ query: buildQuery({ page: 1 }) });
}

function setPage(page) {
  router.replace({ query: buildQuery({ page }) });
}

function reload() {
  fetchBudgets();
}

const tableActions = computed(() => {
  const actionsList = [];

  if (actions.value?.can_show) {
    actionsList.push({
      action: "show",
      label: null,
      icon: "eye",
      variant: "secondary",
      onClick: (row) =>
        router.push({
          name: "BudgetShow",
          params: { uuid: row.uuid },
          query: route.query,
        }),
    });
  }

  if (actions.value?.can_edit) {
    actionsList.push({
      action: "edit",
      label: null,
      icon: "pencil",
      variant: "secondary",
      visible: (row) => Boolean(canEditMap.value[row.uuid]),
      onClick: (row) =>
        router.push({
          name: "BudgetEdit",
          params: { uuid: row.uuid },
          query: route.query,
        }),
    });
  }

  if (actions.value?.can_delete) {
    actionsList.push({
      action: "delete",
      label: null,
      icon: "trash",
      variant: "danger",
      onClick: (row) => deleteRow(row),
    });
  }

  return actionsList;
});

async function deleteRow(row) {
  const result = await Swal.fire({
    title: "Excluir esta estimativa permanentemente?",
    text: "Esta acao e irreversivel.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Sim, excluir",
    cancelButtonText: "Cancelar",
  });

  if (!result.isConfirmed) return;

  isLoading.value = true;
  error.value = null;

  try {
    await deleteBudget(row.uuid);
    await fetchBudgets();
  } catch (err) {
    error.value = "Falha ao excluir a estimativa.";
    console.error(err);
  } finally {
    isLoading.value = false;
  }
}
</script>
