<template>
  <div class="space-y-4">
    <PageHeader
      title="Cotacoes"
      description="Gerencie as cotacoes cadastradas no ambiente demo."
      :badge="headerBadge"
    />

    <ErrorState
      v-if="error"
      title="Nao foi possivel carregar as cotacoes."
      :message="error"
    >
      <template #actions>
        <Button variant="danger" label="Tentar novamente" size="sm" @click="reload" />
      </template>
    </ErrorState>

    <ListCard
      v-else
      title="Listagem"
      subtitle="Busque, filtre e gerencie as cotacoes cadastradas."
    >
      <template #actions>
        <Button v-if="actions.can_create" variant="primary" label="Nova Cotacao" icon="plus" size="sm" @click="openProjectModal" />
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
        title="Nenhuma cotacao encontrada"
        message="Ajuste os filtros para encontrar registros."
      >
        <template #actions>
          <Button v-if="actions.can_create" variant="primary" label="Nova Cotacao" icon="plus" size="sm" @click="openProjectModal" />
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

  <div class="h-14"></div>

  <div
    v-if="isProjectModalOpen"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 px-4"
  >
    <div class="w-full max-w-4xl overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-2xl">
      <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
        <div>
          <h2 class="text-lg font-semibold text-gray-900">Selecionar projeto</h2>
          <p class="text-sm text-gray-500">
            Escolha o projeto para iniciar a geracao da cotacao.
          </p>
        </div>

        <Button variant="secondary" label="Fechar" size="sm" @click="closeProjectModal" />
      </div>

      <div class="space-y-4 p-6">
        <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Nome</label>
            <input
              v-model="projectFilters.name"
              type="text"
              class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Buscar por nome"
            />
          </div>

          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Cliente</label>
            <select
              v-model="projectFilters.customer"
              class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Todos</option>
              <option v-for="option in projectCustomerOptions" :key="option.value" :value="option.value">
                {{ option.label }}
              </option>
            </select>
          </div>

          <div class="flex items-end gap-2">
            <Button variant="primary" label="Buscar" icon="magnifying-glass" size="sm" :loading="isLoadingProjects" @click="fetchProjectsForModal" />
            <Button variant="secondary" label="Limpar" icon="broom" size="sm" :disabled="isLoadingProjects" @click="resetProjectModalFilters" />
          </div>
        </div>

        <LoadingCard v-if="isLoadingProjects" :lines="5" />

        <div v-else class="rounded-2xl border border-gray-200 overflow-hidden">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Selecionar</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Nome</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Cliente</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Estimativas</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Data do registro</th>
              </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 bg-white">
              <tr v-for="project in modalProjects" :key="project.uuid" class="hover:bg-gray-50">
                <td class="px-4 py-3">
                  <input v-model="selectedProjectUuid" type="radio" name="selected_project" :value="project.uuid" />
                </td>
                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ project.name || "—" }}</td>
                <td class="px-4 py-3 text-sm text-gray-700">{{ project.customer || "—" }}</td>
                <td class="px-4 py-3 text-sm text-gray-700">{{ project.budgets ?? "—" }}</td>
                <td class="px-4 py-3 text-sm text-gray-700">{{ formatDateTime(project.created_at) }}</td>
              </tr>

              <tr v-if="modalProjects.length === 0">
                <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-400">
                  Nenhum projeto encontrado.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="flex items-center justify-end gap-2 border-t border-gray-200 px-6 py-4">
        <Button variant="secondary" label="Cancelar" size="sm" @click="closeProjectModal" />
        <Button variant="primary" label="Continuar" icon="arrow-right" size="sm" :disabled="!selectedProjectUuid" @click="goToCreateProposal" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import Swal from "sweetalert2";

import { deleteProjectProposal, indexProjectProposals } from "@/api/projectProposals";
import { indexProjects } from "@/api/projects";
import { formatDateTime } from "@/utils/date";

const route = useRoute();
const router = useRouter();

const rows = ref([]);
const headers = ref([]);
const isLoading = ref(false);
const error = ref(null);
const filtersSchema = ref(null);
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
  proposal_number: route.query.proposal_number || "",
  title: route.query.title || "",
  project: route.query.project || "",
  customer: route.query.customer || "",
  created_at: route.query.created_at || "",
});

const headerBadge = computed(() => {
  if (isLoading.value) return { text: "Carregando", tone: "info" };
  if (error.value) return { text: "Erro", tone: "danger" };
  return { text: `${totalCount.value} registros`, tone: "neutral" };
});

const isProjectModalOpen = ref(false);
const isLoadingProjects = ref(false);
const modalProjects = ref([]);
const selectedProjectUuid = ref("");
const projectCustomerOptions = ref([]);

const projectFilters = ref({
  name: "",
  customer: "",
  created_at: "",
});

function buildQuery(overrides = {}) {
  const page = overrides.page ?? currentPage.value;
  const limit = overrides.limit ?? itemsPerPage.value;
  const query = {
    page,
    limit,
    proposal_number: filters.value.proposal_number || undefined,
    title: filters.value.title || undefined,
    project: filters.value.project || undefined,
    customer: filters.value.customer || undefined,
    created_at: filters.value.created_at || undefined,
  };

  Object.keys(query).forEach((key) => query[key] === undefined && delete query[key]);

  return query;
}

watch(
  () => route.query,
  async () => {
    filters.value = {
      proposal_number: route.query.proposal_number || "",
      title: route.query.title || "",
      project: route.query.project || "",
      customer: route.query.customer || "",
      created_at: route.query.created_at || "",
    };

    await fetchProposals();
  },
  { immediate: true }
);

async function fetchProposals() {
  isLoading.value = true;
  error.value = null;

  try {
    const response = await indexProjectProposals({ ...route.query });

    headers.value = Array.isArray(response?.fields?.table?.headers)
      ? response.fields.table.headers
      : [];
    rows.value = Array.isArray(response?.result?.table?.rows)
      ? response.result.table.rows
      : [];
    filtersSchema.value = response?.fields?.filters ?? null;
    totalCount.value = Number(response?.count || 0);
    totalPages.value = totalCount.value > 0 ? Math.ceil(totalCount.value / itemsPerPage.value) : 1;
    actions.value = response?.metadata?.actions ?? actions.value;
  } catch (err) {
    error.value = "Erro ao carregar cotacoes.";
    console.error(err);
  } finally {
    isLoading.value = false;
  }
}

function applyFilters() {
  router.replace({ query: buildQuery({ page: 1 }) });
}

function resetFilters() {
  filters.value = {
    proposal_number: "",
    title: "",
    project: "",
    customer: "",
    created_at: "",
  };

  router.replace({ query: buildQuery({ page: 1 }) });
}

function setPage(page) {
  router.replace({ query: buildQuery({ page }) });
}

function reload() {
  fetchProposals();
}

async function openProjectModal() {
  isProjectModalOpen.value = true;
  selectedProjectUuid.value = "";
  await fetchProjectsForModal();
}

function closeProjectModal() {
  isProjectModalOpen.value = false;
  selectedProjectUuid.value = "";
}

function resetProjectModalFilters() {
  projectFilters.value = {
    name: "",
    customer: "",
    created_at: "",
  };

  fetchProjectsForModal();
}

async function fetchProjectsForModal() {
  isLoadingProjects.value = true;

  try {
    const params = {
      name: projectFilters.value.name || undefined,
      customer: projectFilters.value.customer || undefined,
      created_at: projectFilters.value.created_at || undefined,
      page: 1,
      limit: 100,
    };

    Object.keys(params).forEach((key) => params[key] === undefined && delete params[key]);

    const response = await indexProjects(params);

    modalProjects.value = Array.isArray(response?.result?.table?.rows)
      ? response.result.table.rows
      : [];

    const customerFilter = response?.fields?.filters?.customer;
    projectCustomerOptions.value = Array.isArray(customerFilter?.options)
      ? customerFilter.options
      : [];
  } catch (err) {
    console.error("Erro ao carregar projetos para o modal:", err);

    await Swal.fire({
      icon: "error",
      title: "Nao foi possivel carregar os projetos",
      text: "Tente novamente.",
      confirmButtonText: "Ok",
    });
  } finally {
    isLoadingProjects.value = false;
  }
}

function goToCreateProposal() {
  if (!selectedProjectUuid.value) return;

  router.push({
    name: "ProjectProposalCreate",
    query: { project: selectedProjectUuid.value },
  });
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
          name: "ProjectProposalShow",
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
      onClick: (row) =>
        router.push({
          name: "ProjectProposalEdit",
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
    title: `Excluir cotacao "${row.proposal_number}"?`,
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
    await deleteProjectProposal(row.uuid);
    await fetchProposals();
  } catch (err) {
    error.value = "Falha ao excluir a cotacao.";
    console.error(err);
  } finally {
    isLoading.value = false;
  }
}
</script>
