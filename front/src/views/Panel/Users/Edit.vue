<!-- ✅ UPDATED: src/views/Panel/Users/Edit.vue (new standard layout) -->
<template>
  <div class="space-y-4">
    <PageHeader
      title="Editar Usuário"
      description="Atualize os dados do usuário, permissões, status e informações adicionais."
      :badge="headerBadge"
    />

    <ErrorState
      v-if="error"
      title="Não foi possível carregar o usuário."
      :message="error"
    >
      <template #actions>
        <Button variant="secondary" label="Voltar" size="sm" @click="goBack" />
        <Button variant="primary" label="Tentar novamente" size="sm" @click="loadUser" />
      </template>
    </ErrorState>

    <ListCard v-else title="Formulário" subtitle="Edite os dados do usuário abaixo.">
      <template #actions>
        <div class="flex items-center gap-2">
          <div
            class="flex items-center gap-2 px-3 py-1.5 rounded-lg border text-sm"
            :class="
              (form.is_active ?? false)
                ? 'bg-green-50 text-green-700 border-green-200'
                : 'bg-red-50 text-red-700 border-red-200'
            "
          >
            <span
              class="h-2.5 w-2.5 rounded-full"
              :class="(form.is_active ?? false) ? 'bg-green-500' : 'bg-red-500'"
            ></span>
            <span class="font-medium">
              {{ (form.is_active ?? false) ? "Ativo" : "Desativado" }}
            </span>
          </div>

          <Button
            variant="secondary"
            label="Voltar"
            icon="arrow-left"
            size="sm"
            :disabled="isSubmitting"
            @click="goBack"
          />
        </div>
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

import { showUser, updateUser } from "@/api/users";

const route = useRoute();
const router = useRouter();

const userUuid = route.params.uuid;

const fields = ref([]);
const form = ref({});
const fieldErrors = ref({});

const isLoading = ref(false);     // load schema + user
const isSubmitting = ref(false);  // submit
const error = ref(null);

const headerBadge = computed(() => {
  if (isLoading.value) return { text: "Carregando", tone: "info" };
  if (isSubmitting.value) return { text: "Salvando", tone: "info" };
  if (error.value) return { text: "Erro", tone: "danger" };
  return { text: "Edição", tone: "neutral" };
});

function goBack() {
  router.push({ name: "Users", query: route.query, });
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

  // ✅ ADDED: support common status keys (keep is_active as priority)
  if (result?.is_active !== undefined) form.value.is_active = Boolean(result.is_active);
  else if (result?.active !== undefined) form.value.is_active = Boolean(result.active);
}

async function loadUser() {
  isLoading.value = true;
  error.value = null;

  try {
    const response = await showUser(userUuid);

    // fields comes in vertical object => normalize to array
    const rawFields = response?.fields ? Object.values(response.fields) : [];
    fields.value = Array.isArray(rawFields) ? rawFields : [];

    initFormFromFields(fields.value);
    fillFormFromResult(fields.value, response?.result || {});
  } catch (err) {
    console.error("Erro ao carregar usuário:", err);
    error.value = "Erro ao carregar dados do usuário.";
  } finally {
    isLoading.value = false;
  }
}

onMounted(loadUser);

async function handleSubmit() {
  isSubmitting.value = true;
  fieldErrors.value = {};
  error.value = null;

  try {
    await updateUser(userUuid, form.value);

    await Swal.fire({
      icon: "success",
      title: "Usuário atualizado com sucesso!",
      text: "Atualizando dados...",
      timer: 1400,
      showConfirmButton: false,
    });

    await loadUser();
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
      error.value = apiRes?.message || "Falha ao salvar usuário.";
    }
  } finally {
    isSubmitting.value = false;
  }
}
</script>
