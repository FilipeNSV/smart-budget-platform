<template>
  <div class="space-y-4">
    <PageHeader
      title="Projeto"
      description="Visualize os dados do projeto e acesse os fluxos demo relacionados."
      :badge="headerBadge"
    />

    <ErrorState
      v-if="error"
      title="Nao foi possivel carregar o projeto."
      :message="error"
    >
      <template #actions>
        <Button variant="secondary" label="Voltar" size="sm" @click="goBack" />
        <Button variant="primary" label="Tentar novamente" size="sm" @click="loadProject" />
      </template>
    </ErrorState>

    <ListCard
      v-else
      title="Detalhes"
      subtitle="Informacoes gerais do projeto."
    >
      <template #actions>
        <div class="flex items-center gap-2">
          <Button variant="secondary" label="Voltar" icon="arrow-left" size="sm" :disabled="isLoading" @click="goBack" />
          <Button variant="secondary" label="Atualizar" icon="rotate" size="sm" :loading="isLoading" @click="loadProject" />
          <Button v-if="actions.can_edit" variant="primary" label="Editar" icon="pencil" size="sm" :disabled="isLoading" @click="goToEdit" />
          <Button v-if="actions.can_create" variant="secondary" label="Nova estimativa" icon="calculator" size="sm" :disabled="isLoading" @click="goToBudgetCreate" />
          <Button v-if="actions.can_create" variant="primary" label="Nova cotacao" icon="plus" size="sm" :disabled="isLoading" @click="goToProposalCreate" />
        </div>
      </template>

      <LoadingCard v-if="isLoading" :lines="8" />

      <div v-else class="space-y-4">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
          <div
            v-for="field in standardFields"
            :key="field.name"
            class="rounded-2xl border border-gray-200 bg-white p-4"
          >
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
              {{ field.label || field.name }}
            </p>
            <p class="mt-1 text-sm font-semibold text-gray-900 break-words">
              {{ formatValue(field, project?.[field.name]) }}
            </p>
          </div>
        </div>

        <div
          v-for="field in repeaterFields"
          :key="field.name"
          class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden"
        >
          <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
            <p class="text-sm font-semibold text-gray-900">
              {{ field.label || "Itens" }}
            </p>
          </div>

          <div class="p-6">
            <div v-if="hasRepeaterItems(field)" class="space-y-3">
              <div
                v-for="(row, idx) in project?.[field.name]"
                :key="row?.uuid || idx"
                class="rounded-2xl border border-gray-200 bg-white p-4"
              >
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                  <div
                    v-for="sub in getRepeaterFields(field)"
                    :key="`${field.name}-${idx}-${sub.name}`"
                  >
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-gray-500">
                      {{ sub.label || sub.name }}
                    </p>
                    <p class="mt-1 text-sm font-semibold text-gray-900 break-words">
                      {{ formatRepeaterValue(sub, row?.[sub.name]) }}
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <p v-else class="text-sm text-gray-400">
              Nenhum item cadastrado.
            </p>
          </div>
        </div>
      </div>
    </ListCard>
  </div>

  <div class="h-14"></div>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { useRoute, useRouter } from "vue-router";

import { showProject } from "@/api/projects";
import { formatDate, formatDateTime } from "@/utils/date";

const route = useRoute();
const router = useRouter();

const projectUuid = route.params.uuid;
const fields = ref([]);
const project = ref(null);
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
  (fields.value || []).filter((field) => field?.name && field.type !== "repeater" && field.type !== "hidden")
);

const repeaterFields = computed(() =>
  (fields.value || []).filter((field) => field?.name && field.type === "repeater")
);

function getRepeaterFields(repeaterField) {
  const inner = repeaterField?.fields || {};
  return Object.values(inner).filter((field) => field?.name && field.type !== "hidden");
}

function hasRepeaterItems(field) {
  const items = project.value?.[field.name];
  return Array.isArray(items) && items.length > 0;
}

function goBack() {
  router.push({ name: "Projects" });
}

function goToEdit() {
  router.push({ name: "ProjectEdit", params: { uuid: projectUuid } });
}

function goToBudgetCreate() {
  router.push({ name: "BudgetCreate", query: { project: projectUuid } });
}

function goToProposalCreate() {
  router.push({ name: "ProjectProposalCreate", query: { project: projectUuid } });
}

async function loadProject() {
  isLoading.value = true;
  error.value = null;

  try {
    const response = await showProject(projectUuid);
    const rawFields = response?.fields ? Object.values(response.fields) : [];
    fields.value = Array.isArray(rawFields) ? rawFields : [];
    project.value = response?.result ?? null;
    actions.value = response?.metadata?.actions ?? actions.value;
  } catch (err) {
    console.error("Erro ao carregar projeto:", err);
    error.value = "Erro ao carregar dados do projeto.";
  } finally {
    isLoading.value = false;
  }
}

function formatBoolean(value) {
  if (value === true) return "Sim";
  if (value === false) return "Nao";
  return "—";
}

function formatSelect(field, value) {
  if (!value) return "—";
  const options = field?.options || [];
  const found = options.find((option) => option?.value === value);
  return found?.label ?? String(value);
}

function formatRepeaterValue(field, value) {
  if (field?.type === "select") return formatSelect(field, value);
  if (field?.type === "boolean") return formatBoolean(value);
  if (field?.type === "date") return formatDate(value);
  if (field?.type === "datetime") return formatDateTime(value);
  return value ? String(value) : "—";
}

function formatValue(field, value) {
  if (!field) return value ?? "—";
  if (field.type === "boolean") return formatBoolean(value);
  if (field.type === "date") return formatDate(value);
  if (field.type === "datetime") return formatDateTime(value);
  if (field.type === "select") return formatSelect(field, value);
  return value ? String(value) : "—";
}

onMounted(loadProject);
</script>
