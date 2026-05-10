<template>
  <div class="w-full">
    <input
      ref="inputRef"
      :id="field?.name"
      type="text"
      inputmode="decimal"
      autocomplete="off"
      :placeholder="placeholder"
      :disabled="disabled"
      :value="displayValue"
      @input="onInput"
      @blur="onBlur"
      @focus="moveCaretToEnd"
      class="w-full h-10 rounded-xl border border-gray-200 bg-white px-4 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100 disabled:bg-gray-50 disabled:text-gray-500"
    />
  </div>
</template>

<script setup>
import { computed, nextTick, ref, watch } from "vue";

const props = defineProps({
  field: { type: Object, required: true },
  modelValue: { type: [String, Number, null], default: "" },
  disabled: { type: Boolean, default: false },
  placeholder: { type: String, default: "0" },
  decimals: { type: Number, default: 2 },
  allowNegative: { type: Boolean, default: false },
  maxIntegerDigits: { type: Number, default: 12 },
});

const emit = defineEmits(["update:modelValue"]);

const inputRef = ref(null);
const internalValue = ref("");

const displayValue = computed(() => internalValue.value);

watch(
  () => props.modelValue,
  (value) => {
    if (value === null || value === undefined || value === "") {
      internalValue.value = "";
      return;
    }

    internalValue.value = normalizeToDisplay(String(value));
  },
  { immediate: true }
);

/**
 * Added: keeps only allowed characters and limits decimal places.
 */
function sanitizeValue(value) {
  let sanitized = String(value).replace(",", ".");

  sanitized = sanitized.replace(/[^\d.-]/g, "");

  if (!props.allowNegative) {
    sanitized = sanitized.replace(/-/g, "");
  } else {
    sanitized = sanitized.replace(/(?!^)-/g, "");
  }

  const parts = sanitized.split(".");
  const integerPartRaw = parts[0] ?? "";
  const decimalPartRaw = parts[1] ?? "";

  const isNegative = integerPartRaw.startsWith("-");
  const integerDigits = integerPartRaw.replace("-", "").replace(/\D/g, "");
  const limitedInteger = integerDigits.slice(0, props.maxIntegerDigits);

  let finalInteger = limitedInteger;

  if (props.allowNegative && isNegative) {
    finalInteger = `-${finalInteger}`;
  }

  if (parts.length === 1) {
    return finalInteger;
  }

  const limitedDecimal = decimalPartRaw.replace(/\D/g, "").slice(0, props.decimals);

  return `${finalInteger}.${limitedDecimal}`;
}

/**
 * Added: converts external value to visual format.
 */
function normalizeToDisplay(value) {
  const sanitized = sanitizeValue(value);

  if (!sanitized) return "";

  return sanitized.replace(".", ",");
}

/**
 * Added: converts visual value to normalized dot format.
 */
function normalizeToEmit(value) {
  const sanitized = sanitizeValue(value);

  if (!sanitized || sanitized === "-" || sanitized === "." || sanitized === "-.") {
    return "";
  }

  return sanitized;
}

function onInput(event) {
  const rawValue = event.target.value;

  internalValue.value = normalizeToDisplay(rawValue);
  emit("update:modelValue", normalizeToEmit(rawValue));
}

function onBlur() {
  const emittedValue = normalizeToEmit(internalValue.value);

  if (emittedValue === "") {
    internalValue.value = "";
    emit("update:modelValue", "");
    return;
  }

  if (props.decimals > 0) {
    const numberValue = Number(emittedValue);

    if (Number.isFinite(numberValue)) {
      internalValue.value = numberValue.toLocaleString("pt-BR", {
        minimumFractionDigits: props.decimals,
        maximumFractionDigits: props.decimals,
      });

      emit("update:modelValue", numberValue.toFixed(props.decimals));
      return;
    }
  }

  internalValue.value = emittedValue.replace(".", ",");
  emit("update:modelValue", emittedValue);
}

async function moveCaretToEnd() {
  await nextTick();

  const element = inputRef.value;
  if (!element) return;

  const end = String(element.value ?? "").length;
  element.setSelectionRange(end, end);
}
</script>