<template>
  <div class="grid grid-cols-1 gap-3 md:grid-cols-4">
    <div
      v-for="(filter, key) in normalizedFilters"
      :key="key"
      class="w-full"
    >
      <!-- TEXT -->
      <div v-if="filter.type === 'text'" class="relative">
        <input
          :name="filter.name"
          type="text"
          v-model="localModel[filter.name]"
          :placeholder="filter.placeholder || `Buscar por ${filter.label?.toLowerCase()}`"
          class="w-full h-10 rounded-xl border border-gray-200 bg-white px-4 text-sm text-gray-900 outline-none transition
                 focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
        />
      </div>

      <!-- DATE -->
      <div v-else-if="filter.type === 'date'" class="relative">
        <input
          :name="filter.name"
          type="date"
          v-model="localModel[filter.name]"
          class="w-full h-10 rounded-xl border border-gray-200 bg-white px-4 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
        />
      </div>

      <!-- SELECT -->
      <div v-else-if="filter.type === 'select'" class="relative">
        <select
          :name="filter.name"
          v-model="localModel[filter.name]"
          class="w-full h-10 rounded-xl border border-gray-200 bg-white px-4 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
          <option :value="''">
            {{ filter.placeholder || filter.label || "Selecione" }}
          </option>

          <option
            v-for="opt in filter.options || []"
            :key="String(opt.value)"
            :value="opt.value"
          >
            {{ opt.label }}
          </option>
        </select>
      </div>

      <!-- FALLBACK -->
      <div v-else class="relative">
        <input
          :name="filter.name"
          type="text"
          v-model="localModel[filter.name]"
          :placeholder="filter.placeholder || filter.label"
          class="w-full h-10 rounded-xl border border-gray-200 bg-white px-4 text-sm text-gray-900 outline-none transition
                 focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
        />
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
  schema: {
    type: Object,
    required: true,
    // Ex.: response.fields.filters
  },
  modelValue: {
    type: Object,
    required: true,
    // Ex.: { name: "", role: "", is_active: "", created_at: "" }
  },
});

const emit = defineEmits(["update:modelValue"]);

const normalizedFilters = computed(() => {
  // schema is an object keyed by filter key
  // we normalize to ensure each filter has a `name` and `type`
  const entries = Object.entries(props.schema || {});
  const normalized = {};

  for (const [key, filter] of entries) {
    normalized[key] = {
      name: filter?.name || key,
      type: filter?.type || "text",
      label: filter?.label || key,
      placeholder: filter?.placeholder,
      options: filter?.options || [],
    };
  }

  return normalized;
});

// Two-way binding without local state copy
const localModel = computed({
  get() {
    return props.modelValue;
  },
  set(value) {
    emit("update:modelValue", value);
  },
});
</script>
