<template>
  <div class="space-y-4">
    <PageHeader
      title="Cotacao"
      description="Visualize os dados e itens da cotacao."
      :badge="headerBadge"
    />

    <ErrorState
      v-if="error"
      title="Nao foi possivel carregar a cotacao."
      :message="error"
    >
      <template #actions>
        <Button variant="secondary" label="Voltar" size="sm" @click="goBack" />
        <Button variant="primary" label="Tentar novamente" size="sm" @click="loadProposal" />
      </template>
    </ErrorState>

    <ListCard
      v-else
      title="Detalhes"
      subtitle="Informacoes gerais da cotacao."
    >
      <template #actions>
        <div class="flex items-center gap-2">
          <Button variant="secondary" label="Voltar" icon="arrow-left" size="sm" :disabled="isLoading" @click="goBack" />
          <Button variant="secondary" label="Atualizar" icon="rotate" size="sm" :loading="isLoading" @click="loadProposal" />
          <Button v-if="actions.can_edit" variant="primary" label="Editar" icon="pencil" size="sm" :disabled="isLoading" @click="goToEdit" />
        </div>
      </template>

      <LoadingCard v-if="isLoading" :lines="8" />

      <template v-else>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
          <div v-for="field in standardFields" :key="field.name" class="rounded-2xl border border-gray-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ field.label || field.name }}</p>
            <p class="mt-1 text-sm font-semibold text-gray-900">{{ formatValue(field, proposal?.[field.name]) }}</p>
          </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
          <div class="rounded-2xl border border-gray-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Subtotal</p>
            <p class="mt-1 text-lg font-bold text-gray-900">{{ formatCurrency(summary.subtotal) }}</p>
          </div>
          <div class="rounded-2xl border border-gray-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Ajuste simples</p>
            <p class="mt-1 text-lg font-bold text-gray-900">{{ formatCurrency(summary.simpleAdjustment) }}</p>
          </div>
          <div class="rounded-2xl border border-gray-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Total</p>
            <p class="mt-1 text-lg font-bold text-gray-900">{{ formatCurrency(summary.total) }}</p>
          </div>
        </div>

        <ListCard title="Itens" subtitle="Itens incluidos na cotacao.">
          <div class="rounded-2xl border border-gray-200 overflow-hidden">
            <Table :headers="itemHeaders" :rows="itemRows" :table-actions="[]" />
          </div>
        </ListCard>
      </template>
    </ListCard>
  </div>

  <div class="h-14"></div>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { useRoute, useRouter } from "vue-router";

import { showProjectProposal } from "@/api/projectProposals";
import { formatDate, formatDateTime } from "@/utils/date";

const route = useRoute();
const router = useRouter();

const proposalUuid = route.params.uuid;
const fields = ref([]);
const proposal = ref(null);
const isLoading = ref(false);
const error = ref(null);

const actions = ref({
  can_create: false,
  can_index: false,
  can_show: false,
  can_edit: false,
  can_delete: false,
});

const headerBadge = computed(() => {
  if (isLoading.value) return { text: "Carregando", tone: "info" };
  if (error.value) return { text: "Erro", tone: "danger" };
  return { text: "Detalhes", tone: "neutral" };
});

const standardFields = computed(() =>
  fields.value.filter((field) => !["items", "subtotal", "total"].includes(field.name))
);

const summary = computed(() => ({
  subtotal: toNumber(proposal.value?.subtotal),
  simpleAdjustment: toNumber(proposal.value?.simple_adjustment),
  total: toNumber(proposal.value?.total),
}));

const itemHeaders = [
  { key: "description", label: "Descricao" },
  { key: "unit", label: "Unidade" },
  { key: "quantity", label: "Quantidade" },
  { key: "unit_price", label: "Valor unitario" },
  { key: "subtotal", label: "Subtotal" },
];

const itemRows = computed(() =>
  Array.isArray(proposal.value?.items)
    ? proposal.value.items.map((item) => ({
        description: item.description || "—",
        unit: item.unit || "—",
        quantity: formatNumber(item.quantity),
        unit_price: formatCurrency(item.unit_price),
        subtotal: formatCurrency(item.subtotal),
      }))
    : []
);

function goBack() {
  router.push({ name: "ProjectProposals" });
}

function goToEdit() {
  router.push({ name: "ProjectProposalEdit", params: { uuid: proposalUuid } });
}

function toNumber(value) {
  if (value === null || value === undefined || value === "") return 0;
  const parsed = Number(String(value).replace(",", "."));
  return Number.isFinite(parsed) ? parsed : 0;
}

function formatNumber(value) {
  return Number(toNumber(value)).toLocaleString("pt-BR", {
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
  });
}

function formatCurrency(value) {
  return Number(toNumber(value)).toLocaleString("pt-BR", {
    style: "currency",
    currency: "BRL",
  });
}

function formatSelect(field, value) {
  const options = field?.options || [];
  const found = options.find((option) => option?.value === value);
  return found?.label ?? value ?? "—";
}

function formatValue(field, value) {
  if (field.type === "date") return formatDate(value);
  if (field.type === "datetime") return formatDateTime(value);
  if (field.type === "select") return formatSelect(field, value);
  if (field.type === "decimal") return formatCurrency(value);

  return value !== undefined && value !== null && value !== "" ? String(value) : "—";
}

async function loadProposal() {
  isLoading.value = true;
  error.value = null;

  try {
    const response = await showProjectProposal(proposalUuid);
    const rawFields = response?.fields ? Object.values(response.fields) : [];
    fields.value = Array.isArray(rawFields) ? rawFields : [];
    proposal.value = response?.result ?? null;
    actions.value = response?.metadata?.actions ?? actions.value;
  } catch (err) {
    console.error("Erro ao carregar cotacao:", err);
    error.value = "Erro ao carregar dados da cotacao.";
  } finally {
    isLoading.value = false;
  }
}

onMounted(loadProposal);
</script>
