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
  modelValue: { type: [String, Number, null], default: "" },
  disabled: { type: Boolean, default: false },
  placeholder: { type: String, default: "000.000.000-00" },
});

const emit = defineEmits(["update:modelValue"]);

const inputRef = ref(null);
const rawDigits = ref("");

const display = computed(() => formatCpf(rawDigits.value));

watch(
  () => props.modelValue,
  (value) => {
    rawDigits.value = String(value || "").replace(/\D/g, "").slice(0, 11);
  },
  { immediate: true }
);

function formatCpf(value) {
  const digits = value.replace(/\D/g, "").slice(0, 11);

  if (digits.length <= 3) return digits;
  if (digits.length <= 6) return digits.replace(/(\d{3})(\d+)/, "$1.$2");
  if (digits.length <= 9) {
    return digits.replace(/(\d{3})(\d{3})(\d+)/, "$1.$2.$3");
  }

  return digits.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, "$1.$2.$3-$4");
}

async function moveCaretToEnd() {
  await nextTick();

  const el = inputRef.value;
  if (!el) return;

  const end = el.value.length;
  el.setSelectionRange(end, end);
}

function emitValue() {
  emit("update:modelValue", rawDigits.value);
}

async function onKeydown(e) {
  if (props.disabled) return;

  const key = e.key;

  if (
    ["Tab", "ArrowLeft", "ArrowRight", "Home", "End"].includes(key)
  ) {
    return;
  }

  if (key === "Backspace") {
    e.preventDefault();

    rawDigits.value = rawDigits.value.slice(0, -1);
    emitValue();

    await moveCaretToEnd();
    return;
  }

  if (key === "Delete") {
    e.preventDefault();

    rawDigits.value = "";
    emitValue();

    await moveCaretToEnd();
    return;
  }

  if (/^\d$/.test(key)) {
    e.preventDefault();

    if (rawDigits.value.length >= 11) {
      await moveCaretToEnd();
      return;
    }

    rawDigits.value += key;
    emitValue();

    await moveCaretToEnd();
    return;
  }

  if (e.ctrlKey || e.metaKey) {
    const allowed = ["a", "c", "x", "v"];

    if (allowed.includes(key.toLowerCase())) return;
  }

  e.preventDefault();

  await moveCaretToEnd();
}

async function onPaste(e) {
  e.preventDefault();

  const text = e.clipboardData?.getData("text") ?? "";

  rawDigits.value = text.replace(/\D/g, "").slice(0, 11);

  emitValue();

  await moveCaretToEnd();
}
</script>