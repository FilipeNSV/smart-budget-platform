<template>
  <div ref="root" class="relative">
    <button
      type="button"
      :id="field?.name"
      class="relative w-full h-10 rounded-xl border border-gray-200 bg-white px-4 pr-10 text-left text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100 disabled:bg-gray-50 disabled:text-gray-500"
      :disabled="disabled"
      @click="toggle"
    >
      <span v-if="selectedLabel" class="block truncate">
        {{ selectedLabel }}
      </span>

      <span v-else class="block truncate text-gray-400">
        {{ placeholder }}
      </span>

      <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center">
        <svg class="h-4 w-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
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
      <!-- SEARCH -->
      <div class="p-2 border-b border-gray-100">
        <input
          v-model="search"
          type="text"
          placeholder="Buscar..."
          class="w-full h-9 rounded-lg border border-gray-200 px-3 text-sm outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
        />
      </div>

      <div class="max-h-64 overflow-auto">
        <button
          v-for="opt in filteredOptions"
          :key="String(opt.value)"
          type="button"
          class="w-full px-4 py-3 text-left text-sm hover:bg-gray-50"
          @mousedown.prevent="selectOption(opt)"
        >
          <div class="font-semibold text-gray-900">
            {{ opt.label }}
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
  modelValue: { type: [String, Number, Boolean, null], default: null },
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
  if (!search.value) return normalizedOptions.value;

  const term = search.value.toLowerCase();

  return normalizedOptions.value.filter((opt) =>
    opt.label.toLowerCase().includes(term)
  );
});

const selectedLabel = computed(() => {
  const found = normalizedOptions.value.find(
    (o) => o.value === props.modelValue
  );

  return found?.label ?? "";
});

function toggle() {
  if (props.disabled) return;

  isOpen.value = !isOpen.value;

  if (!isOpen.value) {
    search.value = "";
  }
}

function selectOption(opt) {
  emit("update:modelValue", opt.value);
  isOpen.value = false;
  search.value = "";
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