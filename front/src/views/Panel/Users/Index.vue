<template>
  <div class="space-y-4">
    <PageHeader
      title="Usuários"
      description="Gerencie usuários do sistema, permissões e status de acesso."
      :badge="headerBadge"
    />

    <ErrorState
      v-if="error"
      title="Não foi possível carregar os usuários."
      :message="error"
    >
      <template #actions>
        <Button
          variant="danger"
          label="Tentar novamente"
          size="sm"
          @click="reload"
        />
      </template>
    </ErrorState>

    <ListCard
      v-else
      title="Listagem"
      subtitle="Busque, filtre e gerencie os usuários cadastrados."
    >
      <template #actions>
        <Button
          v-if="actions.can_create"
          variant="primary"
          label="Novo Usuário"
          icon="plus"
          size="sm"
          @click="goToCreate"
        />
        <Button
          variant="secondary"
          label="Atualizar"
          icon="rotate"
          size="sm"
          :loading="isLoading"
          @click="reload"
        />
      </template>

      <template #filters>
        <div
          class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between"
        >
          <FiltersGenerator
            v-if="filtersSchema"
            :schema="filtersSchema"
            v-model="filters"
          />

          <div class="flex gap-2">
            <Button
              variant="primary"
              label="Buscar"
              icon="magnifying-glass"
              size="sm"
              :loading="isLoading"
              @click="applyFilters"
            />
            <Button
              variant="secondary"
              label="Limpar"
              icon="broom"
              size="sm"
              :disabled="isLoading"
              @click="resetFilters"
            />
          </div>
        </div>
      </template>

      <LoadingCard v-if="isLoading" :lines="6" />

      <EmptyState
        v-else-if="rows.length === 0"
        title="Nenhum usuário encontrado"
        message="Ajuste os filtros ou cadastre um novo usuário."
      >
        <template #actions>
          <Button
            action="create"
            variant="primary"
            label="Novo Usuário"
            icon="plus"
            size="sm"
            @click="goToCreate"
          />
        </template>
      </EmptyState>

      <div v-else class="rounded-2xl border border-gray-200 overflow-hidden">
        <Table :headers="headers" :rows="rows" :tableActions="tableActions" />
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
import { ref, computed, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import Swal from "sweetalert2";

import { indexUsers, deleteUser } from "@/api/users";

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

function parseBool(value) {
  if (value === "true") return true;
  if (value === "false") return false;
  return "";
}

const filters = ref({
  name: route.query.name || "",
  role: route.query.role || "",
  is_active: parseBool(route.query.is_active),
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
    name: filters.value.name || undefined,
    role: filters.value.role || undefined,
    is_active:
      filters.value.is_active !== "" ? filters.value.is_active : undefined,
    created_at: filters.value.created_at || undefined,
  };

  Object.keys(query).forEach((k) => query[k] === undefined && delete query[k]);

  return query;
}

watch(
  () => route.query,
  async () => {
    // Sync local filter UI with URL
    filters.value = {
      name: route.query.name || "",
      role: route.query.role || "",
      is_active: parseBool(route.query.is_active),
      created_at: route.query.created_at || "",
    };

    await fetchUsers();
  },
  { immediate: true }
);

async function fetchUsers() {
  isLoading.value = true;
  error.value = null;

  try {
    // API params are the URL query itself (same contract)
    const params = { ...route.query };

    const response = await indexUsers(params);

    headers.value = Array.isArray(response?.fields?.table?.headers)
      ? response.fields.table.headers
      : [];

    rows.value = Array.isArray(response?.result?.table?.rows)
      ? response.result.table.rows
      : [];

    filtersSchema.value = response?.fields?.filters ?? null;

    totalCount.value = Number(response?.count || 0);

    totalPages.value =
      totalCount.value > 0
        ? Math.ceil(totalCount.value / itemsPerPage.value)
        : 1;

    actions.value = response?.metadata?.actions ?? {
      can_create: false,
      can_index: false,
      can_show: false,
      can_edit: false,
      can_delete: false,
    };
  } catch (err) {
    error.value = "Erro ao carregar usuários.";
    console.error(err);
  } finally {
    isLoading.value = false;
  }
}

// Navigation: only changes URL (watcher fetches)
function goToCreate() {
  router.push({ name: "UserCreate" });
}

function applyFilters() {
  router.replace({ query: buildQuery({ page: 1 }) });
}

function resetFilters() {
  filters.value = { name: "", role: "", is_active: "", created_at: "" };
  router.replace({ query: buildQuery({ page: 1 }) });
}

function setPage(page) {
  router.replace({ query: buildQuery({ page }) });
}

function reload() {
  fetchUsers();
}

// Table actions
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
          name: "UserShow",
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
          name: "UserEdit",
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
    title: `Excluir "${row.name}" permanentemente?`,
    text: "Esta ação é irreversível.",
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
    await deleteUser(row.uuid);
    await fetchUsers();
  } catch (err) {
    error.value = "Falha ao excluir o usuário.";
    console.error(err);
  } finally {
    isLoading.value = false;
  }
}
</script>
