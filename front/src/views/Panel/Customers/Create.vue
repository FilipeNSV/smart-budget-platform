<template>
  <div class="space-y-4">
    <PageHeader
      title="Novo Cliente"
      description="Cadastre um novo cliente e seus dados de contato."
      :badge="headerBadge"
    />

    <ErrorState
      v-if="error"
      title="Não foi possível carregar o formulário."
      :message="error"
    >
      <template #actions>
        <Button variant="secondary" label="Voltar" size="sm" @click="goBack" />
        <Button variant="primary" label="Tentar novamente" size="sm" @click="loadForm" />
      </template>
    </ErrorState>

    <ListCard
      v-else
      title="Formulário"
      subtitle="Preencha os dados do cliente abaixo."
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

      <FormGenerator
        v-else
        :title="null"
        :description="null"
        :fields="fields"
        :form="form"
        :fieldErrors="fieldErrors"
        :isLoading="isSubmitting"
        :onSubmit="handleSubmit"
        :onCancel="goBack"
      />
    </ListCard>
  </div>
  <div class="h-14"></div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { useRouter } from "vue-router";
import Swal from "sweetalert2";

import { createCustomer, storeCustomer } from "@/api/customers";

const router = useRouter();

const fields = ref([]);
const form = ref({});
const fieldErrors = ref({});
const isLoading = ref(false);      // load schema
const isSubmitting = ref(false);   // submit
const error = ref(null);

const headerBadge = computed(() => {
  if (isLoading.value) return { text: "Carregando", tone: "info" };
  if (isSubmitting.value) return { text: "Salvando", tone: "info" };
  if (error.value) return { text: "Erro", tone: "danger" };
  return { text: "Cadastro", tone: "neutral" };
});

function goBack() {
  router.push({ name: "Customers" });
}

function initFormFromFields(apiFields) {
  const initial = {};

  apiFields.forEach((f) => {
    if (f.type === "repeater") {
      initial[f.name] = [];
      return;
    }

    if (f.type === "boolean") {
      initial[f.name] = false;
      return;
    }

    initial[f.name] = "";
  });

  form.value = initial;
}

function buildRepeaterItem(repeaterField) {
  const item = {};
  const innerFields = repeaterField?.fields || {};

  Object.values(innerFields).forEach((inner) => {
    if (!inner?.name) return;

    if (inner.type === "hidden") item[inner.name] = ""; // uuid
    else if (inner.type === "boolean") item[inner.name] = false;
    else item[inner.name] = "";
  });

  return item;
}

function addRepeaterItem(fieldName) {
  const repeaterSchema = fields.value.find((f) => f.name === fieldName);
  if (!repeaterSchema) return;

  form.value[fieldName].push(buildRepeaterItem(repeaterSchema));
}


async function loadForm() {
  isLoading.value = true;
  error.value = null;

  try {
    const response = await createCustomer();

    // Mantendo compatibilidade com o seu backend:
    // response.fields pode vir como objeto de fields no padrão vertical
    const rawFields = response?.fields ? Object.values(response.fields) : [];
    fields.value = Array.isArray(rawFields) ? rawFields : [];

    initFormFromFields(fields.value);
  } catch (err) {
    console.error("Erro ao carregar os campos:", err);
    error.value = "Erro ao carregar o formulário.";
  } finally {
    isLoading.value = false;
  }
}

onMounted(loadForm);

async function handleSubmit() {
  isSubmitting.value = true;
  fieldErrors.value = {};

  try {
    await storeCustomer(form.value);

    await Swal.fire({
      icon: "success",
      title: "Cliente registrado com sucesso!",
      text: "Redirecionando para a lista de clientes...",
      timer: 1600,
      showConfirmButton: false,
    });

    goBack();
  } catch (err) {
    const apiRes = err.response?.data;

    if (apiRes?.errors) {
      fieldErrors.value = apiRes.errors

      // 🔹 Monta lista amigável de erros
      const errorList = Object.entries(apiRes.errors)
        .map(([field, messages]) => {
          const msg = Array.isArray(messages) ? messages[0] : messages;
          return `• ${msg}`;
        }).join("<br>");

      await Swal.fire({
        icon: "error",
        title: "Não foi possível salvar",
        html: `
          <div style="text-align:left">
            <p><b>Verifique os pontos abaixo:</b></p>
            <div style="margin-top:8px">${errorList}</div>
          </div>
        `,
        confirmButtonText: "Ok",
      });
    } else {
      error.value = apiRes?.message || "Falha ao salvar cliente.";
    }
  } finally {
    isSubmitting.value = false;
  }
}
</script>
