<template>
  <div class="relative">
    <input
      :id="field?.name"
      type="text"
      class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
      :placeholder="placeholder"
      :value="inputText"
      :disabled="disabled"
      @input="onInput"
      @focus="onFocus"
      @blur="onBlur"
      autocomplete="off"
    />

    <div
      v-if="isOpen"
      class="absolute z-[9999] mt-2 w-full overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-lg"
    >
      <div class="max-h-64 overflow-auto">
        <div v-if="isLoading" class="px-4 py-3 text-sm text-gray-500">
          Buscando...
        </div>

        <div
          v-else-if="minCharsGuard"
          class="px-4 py-3 text-sm text-gray-500"
        >
          Digite pelo menos {{ minChars }} caracteres.
        </div>

        <div
          v-else-if="items.length === 0"
          class="px-4 py-3 text-sm text-gray-500"
        >
          Nenhum resultado encontrado.
        </div>

        <button
          v-else
          v-for="item in items"
          :key="item.value"
          type="button"
          class="w-full px-4 py-3 text-left text-sm hover:bg-gray-50"
          @mousedown.prevent="selectItem(item)"
        >
          <div class="font-semibold text-gray-900">{{ item.label }}</div>
          <div v-if="item.meta" class="text-xs text-gray-500 mt-0.5">
            {{ item.meta }}
          </div>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, watch } from "vue";
import api from "@/api/main";

/**
 * AsyncSelectField
 * - Renders an autocomplete input that fetches options from an API endpoint.
 * - Emits the selected `value` (usually uuid/id) via v-model.
 *
 * Expected field schema:
 * {
 *   name: "ncm_id",
 *   type: "async-select",
 *   endpoint: "ncms", // relative endpoint (preferred)
 *   searchable: true,
 *   minChars: 2,
 *   searchParam: "search"
 * }
 */

const props = defineProps({
  field: { type: Object, required: true },
  modelValue: { type: [String, Number, null], default: null },
  initialLabel: { type: String, default: "" },
  disabled: { type: Boolean, default: false },
});

const emit = defineEmits(["update:modelValue"]);

const isOpen = ref(false);
const isLoading = ref(false);
const items = ref([]);

const inputText = ref("");
const searchTerm = ref("");

let debounceTimer = null;

const minChars = computed(() => props.field?.minChars ?? 2);
const searchParam = computed(() => props.field?.searchParam || "search");
const endpoint = computed(() => props.field?.endpoint || "");
const placeholder = computed(() => props.field?.placeholder || "Pesquisar...");

const minCharsGuard = computed(() => {
  return (searchTerm.value || "").length < minChars.value;
});

function onFocus() {
  if (props.disabled) return;
  isOpen.value = true;

  if ((searchTerm.value || "").length >= minChars.value) {
    fetchOptions();
  }
}

function onBlur() {
  // Small delay so click can register
  setTimeout(() => {
    isOpen.value = false;
  }, 120);
}

function onInput(e) {
  if (props.disabled) return;
  const value = e?.target?.value ?? "";
  inputText.value = value;
  searchTerm.value = value;

  // Clear selection when user starts typing new term
  emit("update:modelValue", null);

  isOpen.value = true;

  // Debounce fetch
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => {
    if ((searchTerm.value || "").length >= minChars.value) {
      fetchOptions();
    } else {
      items.value = [];
    }
  }, 350);
}

function selectItem(item) {
  inputText.value = item.label;
  emit("update:modelValue", item.value);
  isOpen.value = false;
}

/**
 * Attempts to normalize multiple possible API response formats into:
 * [{ value, label, meta? }]
 */
function normalizeResponseToItems(response) {
  // axios returns {data} sometimes, but your api wrapper may already return data
  const payload = response?.data ?? response ?? {};

  // 1) common: { result: { options: [{label,value}] } }
  const options = payload?.result?.options || payload?.options;
  if (Array.isArray(options)) {
    return options
      .map((o) => ({
        value: o.value ?? o.id ?? o.uuid ?? o.code ?? o.ncm ?? o,
        label: o.label ?? o.name ?? o.description ?? String(o.value ?? o),
        meta: o.meta ?? null,
      }))
      .filter((x) => x.value !== undefined && x.value !== null);
  }

  // 2) your listing-style: { result: { table: { rows: [...] } } }
  const rows = payload?.result?.table?.rows || payload?.rows;
  if (Array.isArray(rows)) {
    return rows
      .map((r) => {
        const value = r.uuid ?? r.id ?? r.value ?? r.code ?? r.ncm ?? null;

        // Try to build a nice label for NCM
        const code = r.code ?? r.ncm ?? r.ncm_code ?? null;
        const desc = r.description ?? r.name ?? r.title ?? null;

        const label =
          r.label ??
          (code && desc ? `${code} - ${desc}` : code || desc || String(value || ""));

        // Optional small meta line
        const meta =
          r.meta ??
          (r.group ? `Grupo: ${r.group}` : null);

        return value ? { value, label, meta } : null;
      })
      .filter(Boolean);
  }

  // 3) fallback: { result: [...] } or payload.result as array
  if (Array.isArray(payload?.result)) {
    return payload.result
      .map((r) => ({
        value: r.uuid ?? r.id ?? r.value ?? r.code ?? r.ncm ?? r,
        label: r.label ?? r.name ?? r.description ?? String(r),
        meta: r.meta ?? null,
      }))
      .filter((x) => x.value !== undefined && x.value !== null);
  }

  return [];
}

async function fetchOptions() {
  if (!endpoint.value) return;

  isLoading.value = true;

  try {
    // Build params: { searchParam: term }
    const params = { [searchParam.value]: searchTerm.value };

    // endpoint can be relative ("ncms") or absolute ("http://...")
    const res = await api.get(endpoint.value, { params });

    items.value = normalizeResponseToItems(res);
  } catch (err) {
    console.error("AsyncSelect fetch error:", err);
    items.value = [];
  } finally {
    isLoading.value = false;
  }
}

// If parent sets a modelValue externally, we keep inputText as-is.
// (If you want to prefill label on Edit, we can add a `labelEndpoint` later.)
watch(
  () => props.initialLabel,
  (label) => {
    if (!label) return;

    if (inputText.value) return;

    inputText.value = label;
  },
  { immediate: true }
);

</script>
