<template>
  <div class="space-y-4">
    <PageHeader
      title="Nova Cotacao"
      description="Crie uma cotacao simples baseada nos itens do projeto."
      :badge="headerBadge"
    />

    <ErrorState
      v-if="error"
      title="Nao foi possivel carregar o formulario."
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
      subtitle="Revise os dados da cotacao antes de salvar."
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

      <LoadingCard v-if="isLoading" :lines="10" />

      <template v-else>
        <FormGenerator
          :title="null"
          :description="null"
          :fields="editableFields"
          :form="form"
          :fieldErrors="fieldErrors"
          :isLoading="isSubmitting"
          submitLabel="Salvar cotacao"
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

import {
  createProjectProposal,
  storeProjectProposal,
} from "@/api/projectProposals";

const route = useRoute();
const router = useRouter();

const projectUuid = route.query.project || route.params.project || "";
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
  return { text: "Cadastro", tone: "neutral" };
});

const editableFields = computed(() =>
  fields.value.filter((field) => !["proposal_number"].includes(field.name))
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
  if (projectUuid) {
    router.push({ name: "ProjectShow", params: { uuid: projectUuid } });
    return;
  }

  router.push({ name: "ProjectProposals" });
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
  if (!projectUuid) {
    error.value = "Projeto nao informado para a cotacao.";
    return;
  }

  isLoading.value = true;
  error.value = null;

  try {
    const response = await createProjectProposal(projectUuid);
    const rawFields = response?.fields ? Object.values(response.fields) : [];
    fields.value = Array.isArray(rawFields) ? rawFields : [];
    initForm(fields.value, response?.result || {});
  } catch (err) {
    console.error("Erro ao carregar cotacao:", err);
    error.value = "Erro ao carregar o formulario da cotacao.";
  } finally {
    isLoading.value = false;
  }
}

async function handleSubmit() {
  isSubmitting.value = true;
  fieldErrors.value = {};
  error.value = null;

  try {
    const response = await storeProjectProposal(form.value);
    const proposalUuid = response?.result?.uuid;

    await Swal.fire({
      icon: "success",
      title: "Cotacao salva com sucesso!",
      text: "Redirecionando para os detalhes...",
      timer: 1400,
      showConfirmButton: false,
    });

    if (proposalUuid) {
      router.push({ name: "ProjectProposalShow", params: { uuid: proposalUuid } });
      return;
    }

    router.push({ name: "ProjectProposals" });
  } catch (err) {
    const apiRes = err?.response?.data;

    if (apiRes?.errors) {
      fieldErrors.value = apiRes.errors;
      return;
    }

    error.value = apiRes?.message || "Falha ao salvar a cotacao.";
  } finally {
    isSubmitting.value = false;
  }
}

onMounted(loadForm);
</script>
