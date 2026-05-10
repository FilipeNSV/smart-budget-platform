<template>
  <div class="space-y-4">
    <PageHeader
      title="Cliente"
      description="Visualize os dados do cliente e o status."
      :badge="headerBadge"
    />

    <ErrorState
      v-if="error"
      title="Não foi possível carregar o cliente."
      :message="error"
    >
      <template #actions>
        <Button variant="secondary" label="Voltar" size="sm" @click="goBack" />
        <Button variant="primary" label="Tentar novamente" size="sm" @click="loadCustomer" />
      </template>
    </ErrorState>

    <ListCard
      v-else
      title="Detalhes"
      subtitle="Informações gerais do cliente."
    >
      <template #actions>
        <div class="flex items-center gap-2">
          <div
            v-if="statusBadge"
            class="flex items-center gap-2 px-3 py-1.5 rounded-lg border text-sm"
            :class="statusBadge.toneClass"
          >
            <span class="h-2.5 w-2.5 rounded-full" :class="statusBadge.dotClass"></span>
            <span class="font-medium">{{ statusBadge.text }}</span>
          </div>

          <Button
            variant="secondary"
            label="Voltar"
            icon="arrow-left"
            size="sm"
            :disabled="isLoading"
            @click="goBack"
          />
          <Button
            variant="secondary"
            label="Atualizar"
            icon="rotate"
            size="sm"
            :loading="isLoading"
            @click="loadCustomer"
          />
          <Button
            v-if="actions.can_edit"
            variant="primary"
            label="Editar"
            icon="pencil"
            size="sm"
            :disabled="isLoading"
            @click="goToEdit"
          />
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
            <div class="flex items-start justify-between gap-2">
              <div class="w-full">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                  {{ field.label || field.name }}
                </p>
                <p class="mt-1 text-sm font-semibold text-gray-900 break-words">
                  {{ formatValue(field, customer?.[field.name]) }}
                </p>
              </div>
              <span
                v-if="field.required"
                class="inline-flex rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700"
              >
                Obrigatório
              </span>
            </div>
          </div>
        </div>

        <div
          v-for="field in repeaterFields"
          :key="field.name"
          class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden"
        >
          <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <p class="text-sm font-semibold text-gray-900">
              {{ field.label || "Itens" }}
            </p>
            <p class="text-xs text-gray-500">
              {{ field.item_label ? `Lista de ${field.item_label.toLowerCase()}s.` : "Lista de itens cadastrados." }}
            </p>
          </div>

          <div class="p-6">
            <div v-if="hasRepeaterItems(field)" class="space-y-3">
              <div
                v-for="(row, idx) in customer?.[field.name]"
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

import { showCustomer } from "@/api/customers";
import { formatDateTime, formatDate } from '@/utils/date';

const route = useRoute();
const router = useRouter();

const customerUuid = route.params.uuid;

const fields = ref([]);
const customer = ref(null);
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

  if (customer.value?.is_active === true) return { text: "Ativo", tone: "success" };
  if (customer.value?.is_active === false) return { text: "Inativo", tone: "danger" };

  return { text: "Detalhes", tone: "neutral" };
});

const statusBadge = computed(() => {
  if (customer.value?.is_active === true) {
    return {
      text: "Ativo",
      toneClass: "bg-green-50 text-green-700 border-green-200",
      dotClass: "bg-green-500",
    };
  }

  if (customer.value?.is_active === false) {
    return {
      text: "Inativo",
      toneClass: "bg-red-50 text-red-700 border-red-200",
      dotClass: "bg-red-500",
    };
  }

  return null;
});

const standardFields = computed(() =>
  (fields.value || []).filter(
    (f) =>
      f?.name &&
      f.type !== "repeater" &&
      f.type !== "hidden" &&
      f.name !== "is_active"
  )
);

const repeaterFields = computed(() =>
  (fields.value || []).filter((f) => f?.name && f.type === "repeater")
);

function getRepeaterFields(repeaterField) {
  const inner = repeaterField?.fields || {};
  return Object.values(inner).filter((f) => f?.name && f.type !== "hidden");
}

function hasRepeaterItems(field) {
  const items = customer.value?.[field.name];
  return Array.isArray(items) && items.length > 0;
}

function goBack() {
  router.push({ name: "Customers" });
}

function goToEdit() {
  router.push({ name: "CustomerEdit", params: { uuid: customerUuid } });
}

async function loadCustomer() {
  isLoading.value = true;
  error.value = null;

  try {
    const response = await showCustomer(customerUuid);

    const rawFields = response?.fields ? Object.values(response.fields) : [];
    fields.value = Array.isArray(rawFields) ? rawFields : [];

    customer.value = response?.result ?? null;

    actions.value = response?.metadata?.actions ?? {
      can_create: false,
      can_index: false,
      can_show: false,
      can_edit: false,
      can_delete: false,
    };
  } catch (err) {
    console.error("Erro ao carregar cliente:", err);
    error.value = "Erro ao carregar dados do cliente.";
  } finally {
    isLoading.value = false;
  }
}

const formatBoolean = (value) =>
  value === true ? "Sim" : value === false ? "Não" : "—";

const formatSelect = (field, value) => {
  if (!value) return "—";
  const options = field?.options || [];
  const found = options.find((o) => o?.value === value);
  return found?.label ?? String(value);
};

const formatRepeaterValue = (subField, value) => {
  if (subField?.type === "select") {
    const options = subField?.options || [];
    const found = options.find((o) => o?.value === value);
    return found?.label ?? (value || "—");
  }
  if (subField?.type === "boolean") return formatBoolean(value);
  if (subField?.type === "date") return formatDate(value);
  if (subField?.type === "datetime") return formatDateTime(value);
  return value ? String(value) : "—";
};

const formatValue = (field, value) => {
  if (!field) return value ?? "—";
  if (field.type === "boolean") return formatBoolean(value);
  if (field.type === "date") return formatDate(value);
  if (field.type === "datetime") return formatDateTime(value);
  if (field.type === "select") return formatSelect(field, value);
  return value ? String(value) : "—";
};

onMounted(loadCustomer);
</script>
