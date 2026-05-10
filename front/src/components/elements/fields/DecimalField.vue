<template>
  <div class="w-full">
    <input
      ref="inputRef"
      :id="field?.name"
      type="text"
      inputmode="numeric"
      autocomplete="off"
      :placeholder="placeholder"
      :disabled="disabled"
      :value="display"
      @keydown="onKeydown"
      @paste="onPaste"
      @focus="moveCaretToEnd"
      class="w-full h-10 rounded-xl border border-gray-200 bg-white px-4 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100 disabled:bg-gray-50 disabled:text-gray-500"
    />
  </div>
</template>

<script setup>
import { computed, nextTick, ref, watch } from "vue";

const props = defineProps({
  field: { type: Object, required: true },
  modelValue: { type: [String, Number, null], default: "" }, // normalized "1234.56" or number
  disabled: { type: Boolean, default: false },
  placeholder: { type: String, default: "0,00" },
  decimals: { type: Number, default: 2 },
  maxDigits: { type: Number, default: 14 }, // opcional: limita tamanho (centavos)
});

const emit = defineEmits(["update:modelValue"]);

const inputRef = ref(null);

/**
 * rawDigits = somente dígitos representando o valor em "menor unidade"
 * Ex: decimals=2 => "123" => 1,23
 */
const rawDigits = ref("");

const display = computed(() => formatFromDigits(rawDigits.value));

watch(
  () => props.modelValue,
  (v) => {
    // Sync externo -> rawDigits
    if (v === null || v === undefined || v === "") {
      rawDigits.value = "";
      return;
    }

    const n = typeof v === "number" ? v : Number(String(v).replace(",", "."));
    if (!Number.isFinite(n)) {
      rawDigits.value = "";
      return;
    }

    rawDigits.value = numberToDigits(n, props.decimals);
  },
  { immediate: true }
);

function pow10(decimals) {
  return 10 ** Math.max(0, decimals);
}

function numberToDigits(n, decimals) {
  const factor = pow10(decimals);
  const asInt = Math.round(Math.abs(n) * factor);
  return String(asInt);
}

function digitsToNormalizedDot(digits) {
  if (!digits) return "";

  const factor = pow10(props.decimals);
  const intVal = Number(digits);
  if (!Number.isFinite(intVal)) return "";

  const value = intVal / factor;
  return value.toFixed(props.decimals); // "1234.56"
}

function formatFromDigits(digits) {
  const factor = pow10(props.decimals);
  const intVal = digits ? Number(digits) : 0;

  if (!Number.isFinite(intVal)) return "";

  const value = intVal / factor;

  return value.toLocaleString("pt-BR", {
    minimumFractionDigits: props.decimals,
    maximumFractionDigits: props.decimals,
  });
}

async function moveCaretToEnd() {
  await nextTick();
  const el = inputRef.value;
  if (!el) return;

  const end = String(el.value ?? "").length;
  el.setSelectionRange(end, end);
}

function emitNormalized() {
  emit("update:modelValue", digitsToNormalizedDot(rawDigits.value));
}

function canAppendDigits(extraCount = 1) {
  return (rawDigits.value.length + extraCount) <= props.maxDigits;
}

async function onKeydown(e) {
  if (props.disabled) return;

  const key = e.key;

  // Permite navegação básica
  if (
    key === "Tab" ||
    key === "ArrowLeft" ||
    key === "ArrowRight" ||
    key === "Home" ||
    key === "End"
  ) {
    return;
  }

  // Backspace: remove último dígito
  if (key === "Backspace") {
    e.preventDefault();
    rawDigits.value = rawDigits.value.slice(0, -1);
    emitNormalized();
    await moveCaretToEnd();
    return;
  }

  // Delete: limpa tudo (UX comum em input mascarado)
  if (key === "Delete") {
    e.preventDefault();
    rawDigits.value = "";
    emitNormalized();
    await moveCaretToEnd();
    return;
  }

  // Só aceita dígitos (0-9)
  if (/^\d$/.test(key)) {
    e.preventDefault();

    if (!canAppendDigits(1)) {
      await moveCaretToEnd();
      return;
    }

    // evita crescimento com zeros à esquerda exagerado
    if (rawDigits.value === "0") rawDigits.value = "";

    rawDigits.value += key;
    emitNormalized();
    await moveCaretToEnd();
    return;
  }

  // Bloqueia vírgula/ponto e qualquer outro caractere (impede ",,")
  if (key === "," || key === ".") {
    e.preventDefault();
    await moveCaretToEnd();
    return;
  }

  // Permite ctrl/cmd + atalhos comuns (copy, cut, select all)
  if (e.ctrlKey || e.metaKey) {
    const allowed = ["a", "c", "x", "v"];
    if (allowed.includes(key.toLowerCase())) return;
  }

  // Bloqueia o resto
  e.preventDefault();
  await moveCaretToEnd();
}

async function onPaste(e) {
  if (props.disabled) return;

  e.preventDefault();

  const text = (e.clipboardData?.getData("text") ?? "").toString();
  const digits = text.replace(/\D/g, "");

  if (!digits) {
    await moveCaretToEnd();
    return;
  }

  const available = props.maxDigits - rawDigits.value.length;
  if (available <= 0) {
    await moveCaretToEnd();
    return;
  }

  rawDigits.value += digits.slice(0, available);
  rawDigits.value = rawDigits.value.replace(/^0+(?=\d)/, ""); // normaliza zeros à esquerda

  emitNormalized();
  await moveCaretToEnd();
}
</script>