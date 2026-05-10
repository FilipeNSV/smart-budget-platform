<template>
  <div class="space-y-4">
    <PageHeader
      title="Editar Estimativa"
      description="Atualize os itens e o ajuste simples da estimativa."
      :badge="headerBadge"
    />

    <ErrorState
      v-if="error"
      title="Nao foi possivel carregar a estimativa."
      :message="error"
    >
      <template #actions>
        <Button variant="secondary" label="Voltar" size="sm" @click="goBack" />
        <Button variant="primary" label="Tentar novamente" size="sm" @click="loadForm" />
      </template>
    </ErrorState>

    <ListCard
      v-else
      title="Formulario"
      subtitle="Edite os dados da estimativa."
    >
      <template #actions>
        <Button
          variant="secondary"
          label="Voltar"
          icon="arrow-left"
          size="sm"
          :disabled="isSubmitting"
          @click="goBack"
        />
      </template>

      <LoadingCard v-if="isLoading" :lines="8" />

      <template v-else>
        <FormGenerator
          :title="null"
          :description="null"
          :fields="editableFields"
          :form="form"
          :fieldErrors="fieldErrors"
          :isLoading="isSubmitting"
          submitLabel="Salvar alteracoes"
          :onSubmit="handleSubmit"
          :onCancel="goBack"
        />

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
      </template>
    </ListCard>
  </div>

  <div class="h-14"></div>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { useRoute, useRouter } from "vue-router";
import Swal from "sweetalert2";

import { showBudget, updateBudget } from "@/api/budgets";

const route = useRoute();
const router = useRouter();

const budgetUuid = route.params.uuid;
const fields = ref([]);
const form = ref({});
const fieldErrors = ref({});
const isLoading = ref(false);
const isSubmitting = ref(false);
const error = ref(null);

const headerBadge = computed(() => {
  if (isLoading.value) return { text: "Carregando", tone: "info" };
  if (isSubmitting.value) return { text: "Salvando", tone: "info" };
  if (error.value) return { text: "Erro", tone: "danger" };
  return { text: "Edicao", tone: "warning" };
});

const editableFields = computed(() =>
  fields.value.filter((field) => !["subtotal", "total", "created_at"].includes(field.name))
);

const summary = computed(() => {
  const items = Array.isArray(form.value.items) ? form.value.items : [];
  const subtotal = items.reduce((total, item) => {
    return total + toNumber(item.quantity) * toNumber(item.unit_price);
  }, 0);
  const simpleAdjustment = toNumber(form.value.simple_adjustment);

  return { subtotal, simpleAdjustment, total: subtotal + simpleAdjustment };
});

function goBack() {
  router.push({
    name: "BudgetShow",
    params: { uuid: budgetUuid },
    query: route.query,
  });
}

function getDefaultFieldValue(field) {
  if (field.type === "repeater") return [];
  if (field.type === "boolean") return false;
  return "";
}

function initForm(apiFields, result = {}) {
  const initial = {};

  apiFields.forEach((field) => {
    const value = result?.[field.name];
    initial[field.name] = value ?? getDefaultFieldValue(field);
  });

  form.value = initial;
}

function toNumber(value) {
  if (value === null || value === undefined || value === "") return 0;
  const parsed = Number(String(value).replace(",", "."));
  return Number.isFinite(parsed) ? parsed : 0;
}

function formatCurrency(value) {
  return Number(value || 0).toLocaleString("pt-BR", {
    style: "currency",
    currency: "BRL",
  });
}

async function loadForm() {
  isLoading.value = true;
  error.value = null;
  fieldErrors.value = {};

  try {
    const response = await showBudget(budgetUuid);
    const rawFields = response?.fields ? Object.values(response.fields) : [];
    fields.value = Array.isArray(rawFields) ? rawFields : [];
    initForm(fields.value, response?.result || {});
  } catch (err) {
    console.error("Erro ao carregar estimativa:", err);
    error.value = "Erro ao carregar a estimativa.";
  } finally {
    isLoading.value = false;
  }
}

async function handleSubmit() {
  isSubmitting.value = true;
  fieldErrors.value = {};
  error.value = null;

  try {
    await updateBudget(budgetUuid, form.value);

    await Swal.fire({
      icon: "success",
      title: "Estimativa atualizada com sucesso!",
      text: "Redirecionando para os detalhes...",
      timer: 1400,
      showConfirmButton: false,
    });

    router.push({ name: "BudgetShow", params: { uuid: budgetUuid } });
  } catch (err) {
    const apiRes = err?.response?.data;

    if (apiRes?.errors) {
      fieldErrors.value = apiRes.errors;
      return;
    }

    error.value = apiRes?.message || "Falha ao atualizar a estimativa.";
  } finally {
    isSubmitting.value = false;
  }
}

onMounted(loadForm);
</script>
