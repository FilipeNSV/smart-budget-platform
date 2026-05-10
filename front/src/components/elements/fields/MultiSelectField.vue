<template>
  <div ref="root" class="relative">
    <button
      type="button"
      :id="field?.name"
      class="relative w-full min-h-10 rounded-xl border border-gray-200 bg-white px-4 pr-10 text-left text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100 disabled:bg-gray-50 disabled:text-gray-500"
      :disabled="disabled"
      @click="toggle"
    >
      <!-- Selected chips -->
      <div v-if="selectedOptions.length > 0" class="flex flex-wrap gap-2 py-2">
        <span
          v-for="opt in selectedOptions"
          :key="String(opt.value)"
          class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs font-semibold text-gray-800"
        >
          <span class="max-w-[220px] truncate">{{ opt.label }}</span>

          <button
            type="button"
            class="rounded-full p-1 text-gray-500 hover:bg-gray-100 hover:text-gray-700"
            @mousedown.prevent="removeOption(opt.value)"
            :disabled="disabled"
            aria-label="Remover"
            title="Remover"
          >
            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
              <path
                fill-rule="evenodd"
                d="M4.22 4.22a.75.75 0 011.06 0L10 8.94l4.72-4.72a.75.75 0 111.06 1.06L11.06 10l4.72 4.72a.75.75 0 11-1.06 1.06L10 11.06l-4.72 4.72a.75.75 0 11-1.06-1.06L8.94 10 4.22 5.28a.75.75 0 010-1.06z"
                clip-rule="evenodd"
              />
            </svg>
          </button>
        </span>
      </div>

      <!-- Placeholder -->
      <span v-else class="block truncate py-2 text-gray-400">
        {{ placeholder }}
      </span>

      <span
        class="pointer-events-none absolute inset-y-0 right-3 flex items-center"
      >
        <svg
          class="h-4 w-4 text-gray-400"
          viewBox="0 0 20 20"
          fill="currentColor"
        >
          <path
            fill-rule="evenodd"
            d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
            clip-rule="evenodd"
          />
        </svg>
      </span>
    </button>

    <div
      v-if="isOpen"
      class="absolute z-[9999] mt-2 w-full overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-xl"
    >
      <!-- Search -->
      <div class="border-b border-gray-100 p-3">
        <input
          v-model="search"
          type="text"
          placeholder="Buscar..."
          class="w-full h-9 rounded-lg border border-gray-200 px-3 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
        />
      </div>

      <!-- Actions -->
      <div
        class="flex items-center justify-between gap-2 border-b border-gray-100 px-4 py-3"
      >
        <div class="text-xs font-semibold text-gray-700">
          Selecionados: {{ selectedValues.length }}
          <span v-if="maxSelected" class="text-gray-400">
            / {{ maxSelected }}
          </span>
        </div>

        <div class="flex items-center gap-2">
          <button
            type="button"
            class="rounded-lg px-3 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-50"
            @mousedown.prevent="selectAll"
            :disabled="disabled || filteredOptions.length === 0 || isAtMaxForSelection"
            title="Selecionar todos"
          >
            Selecionar todos
          </button>

          <button
            type="button"
            class="rounded-lg px-3 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-50"
            @mousedown.prevent="clearAll"
            :disabled="disabled || selectedValues.length === 0"
            title="Limpar"
          >
            Limpar
          </button>
        </div>
      </div>

      <!-- List -->
      <div class="max-h-64 overflow-auto">
        <button
          v-for="opt in filteredOptions"
          :key="String(opt.value)"
          type="button"
          class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm hover:bg-gray-50"
          @mousedown.prevent="toggleOption(opt.value)"
          :disabled="disabled || (isAtMax && !isSelected(opt.value))"
        >
          <div class="min-w-0">
            <div class="truncate font-semibold text-gray-900">
              {{ opt.label }}
            </div>
          </div>

          <div class="flex items-center gap-2">
            <span
              v-if="isSelected(opt.value)"
              class="inline-flex items-center rounded-full bg-green-100 px-2 py-1 text-[11px] font-semibold text-green-700"
            >
              Selecionado
            </span>

            <span
              v-else-if="isAtMax"
              class="inline-flex items-center rounded-full bg-gray-100 px-2 py-1 text-[11px] font-semibold text-gray-500"
              title="Limite atingido"
            >
              Limite
            </span>
          </div>
        </button>

        <div
          v-if="filteredOptions.length === 0"
          class="px-4 py-3 text-sm text-gray-500"
        >
          Nenhuma opção encontrada.
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, ref } from "vue";

const props = defineProps({
  field: { type: Object, required: true },
  modelValue: { type: Array, default: () => [] },
  disabled: { type: Boolean, default: false },
  placeholder: { type: String, default: "Selecione..." },
});

const emit = defineEmits(["update:modelValue"]);

const root = ref(null);
const isOpen = ref(false);
const search = ref("");

const normalizedOptions = computed(() => {
  const options = props.field?.options || [];

  if (!Array.isArray(options)) return [];

  return options
    .map((o) => ({
      value: o?.value,
      label: o?.label ?? String(o?.value ?? ""),
    }))
    .filter((o) => o.value !== undefined && o.value !== null);
});

const filteredOptions = computed(() => {
  const term = search.value.trim().toLowerCase();

  if (!term) {
    return normalizedOptions.value;
  }

  return normalizedOptions.value.filter((option) =>
    String(option.label).toLowerCase().includes(term)
  );
});

const selectedValues = computed(() => {
  return Array.isArray(props.modelValue) ? props.modelValue : [];
});

const selectedOptions = computed(() => {
  const map = new Map(normalizedOptions.value.map((o) => [o.value, o]));
  return selectedValues.value.map((v) => map.get(v)).filter(Boolean);
});

const maxSelected = computed(() => {
  const max = props.field?.max;

  if (max === undefined || max === null) return null;

  const numberValue = Number(max);

  return Number.isFinite(numberValue) && numberValue > 0
    ? numberValue
    : null;
});

const isAtMax = computed(() => {
  if (!maxSelected.value) return false;
  return selectedValues.value.length >= maxSelected.value;
});

const isAtMaxForSelection = computed(() => {
  if (!maxSelected.value) return false;
  return selectedValues.value.length >= maxSelected.value;
});

function isSelected(value) {
  return selectedValues.value.includes(value);
}

function toggle() {
  if (props.disabled) return;

  isOpen.value = !isOpen.value;

  if (!isOpen.value) {
    search.value = "";
  }
}

function toggleOption(value) {
  if (props.disabled) return;

  const current = [...selectedValues.value];

  if (current.includes(value)) {
    emit(
      "update:modelValue",
      current.filter((v) => v !== value)
    );
    return;
  }

  if (maxSelected.value && current.length >= maxSelected.value) {
    return;
  }

  current.push(value);
  emit("update:modelValue", current);
}

function removeOption(value) {
  if (props.disabled) return;

  emit(
    "update:modelValue",
    selectedValues.value.filter((v) => v !== value)
  );
}

function clearAll() {
  if (props.disabled) return;

  emit("update:modelValue", []);
}

function selectAll() {
  if (props.disabled) return;

  const filteredValues = filteredOptions.value.map((o) => o.value);

  if (maxSelected.value) {
    const merged = [...new Set([...selectedValues.value, ...filteredValues])];
    emit("update:modelValue", merged.slice(0, maxSelected.value));
    return;
  }

  emit("update:modelValue", [...new Set([...selectedValues.value, ...filteredValues])]);
}

function handleClickOutside(e) {
  if (!root.value) return;

  if (!root.value.contains(e.target)) {
    isOpen.value = false;
    search.value = "";
  }
}

document.addEventListener("click", handleClickOutside);

onBeforeUnmount(() => {
  document.removeEventListener("click", handleClickOutside);
});
</script>