<template>
  <div class="space-y-4">
    <PageHeader
      title="Editar projeto"
      description="Atualize os dados do projeto e informações adicionais."
      :badge="headerBadge"
    />

    <ErrorState
      v-if="error"
      title="Não foi possível carregar o projeto."
      :message="error"
    >
      <template #actions>
        <Button variant="secondary" label="Voltar" size="sm" @click="goBack" />
        <Button variant="primary" label="Tentar novamente" size="sm" @click="loadProject" />
      </template>
    </ErrorState>

    <ListCard v-else title="Formulário" subtitle="Edite os dados do projeto abaixo.">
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
import { useRoute, useRouter } from "vue-router";
import Swal from "sweetalert2";

import { showProject, updateProject } from "@/api/projects";

const route = useRoute();
const router = useRouter();

const projectId = route.params.uuid;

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
  return { text: "Edição", tone: "neutral" };
});

function goBack() {
  router.push({ name: "Projects", query: route.query, });
}

// ✅ ADDED: init defaults based on schema (handles repeater/boolean)
function initFormFromFields(apiFields) {
  const initial = {};

  apiFields.forEach((f) => {
    if (f.type === "repeater") initial[f.name] = [];
    else if (f.type === "boolean") initial[f.name] = false;
    else initial[f.name] = "";
  });

  form.value = initial;
}

// ✅ ADDED: map backend result into form respecting repeaters
function fillFormFromResult(apiFields, result) {
  apiFields.forEach((f) => {
    if (!f?.name) return;

    if (f.type === "repeater") {
      // backend sends array or null
      form.value[f.name] = Array.isArray(result?.[f.name]) ? result[f.name] : [];
      return;
    }

    if (f.type === "boolean") {
      form.value[f.name] = Boolean(result?.[f.name]);
      return;
    }

    form.value[f.name] = result?.[f.name] ?? "";
  });
}

async function loadProject() {
  isLoading.value = true;
  error.value = null;

  try {
    const response = await showProject(projectId);

    // fields comes in vertical object => normalize to array
    const rawFields = response?.fields ? Object.values(response.fields) : [];
    fields.value = Array.isArray(rawFields) ? rawFields : [];

    initFormFromFields(fields.value);
    fillFormFromResult(fields.value, response?.result || {});
  } catch (err) {
    console.error("Erro ao carregar projeto:", err);
    error.value = "Erro ao carregar dados do projeto.";
  } finally {
    isLoading.value = false;
  }
}

onMounted(loadProject);

async function handleSubmit() {
  isSubmitting.value = true;
  fieldErrors.value = {};
  error.value = null;

  try {
    await updateProject(projectId, form.value);

    await Swal.fire({
      icon: "success",
      title: "Projeto atualizado com sucesso!",
      text: "Atualizando dados...",
      timer: 1400,
      showConfirmButton: false,
    });

    await loadProject();
  } catch (err) {
    const apiRes = err?.response?.data;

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
      error.value = apiRes?.message || "Falha ao salvar projeto.";
    }
  } finally {
    isSubmitting.value = false;
  }
}
</script>
