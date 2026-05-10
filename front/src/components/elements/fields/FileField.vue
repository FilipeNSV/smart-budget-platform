<template>
  <div class="w-full">
    <div
      class="rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 transition focus-within:border-blue-400 focus-within:ring-2 focus-within:ring-blue-100 disabled:bg-gray-50 disabled:text-gray-500"
      :class="{ 'opacity-60 cursor-not-allowed': disabled }"
    >
      <div class="flex items-center gap-3">
        <input
          ref="inputRef"
          :id="field?.name"
          type="file"
          :accept="accept"
          :disabled="disabled"
          class="hidden"
          @change="onChange"
        />

        <button
          type="button"
          class="inline-flex h-10 items-center rounded-xl border border-gray-200 bg-white px-4 text-sm font-medium text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed"
          :disabled="disabled"
          @click="openFilePicker"
        >
          Selecionar arquivo
        </button>

        <div class="min-w-0 flex-1">
          <p class="truncate text-sm text-gray-900">
            {{ fileName || placeholder }}
          </p>

          <p v-if="previewUrl" class="mt-1 text-xs text-blue-600">
            Arquivo pronto para envio
          </p>
        </div>

        <button
          v-if="modelValue"
          type="button"
          class="inline-flex h-9 items-center rounded-xl border border-red-200 bg-red-50 px-3 text-xs font-medium text-red-600 transition hover:bg-red-100"
          :disabled="disabled"
          @click="clearFile"
        >
          Remover
        </button>
      </div>

      <div v-if="previewUrl" class="mt-4">
        <img
          :src="previewUrl"
          alt="Preview"
          class="max-h-44 rounded-xl border border-gray-200 object-contain"
        />
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, ref, watch } from "vue";

const props = defineProps({
  field: { type: Object, required: true },
  modelValue: { type: [File, String, null], default: null },
  disabled: { type: Boolean, default: false },
  placeholder: { type: String, default: "Nenhum arquivo selecionado" },
  accept: { type: String, default: "image/*" },
});

const emit = defineEmits(["update:modelValue"]);

const inputRef = ref(null);
const localPreviewUrl = ref(null);

const previewUrl = computed(() => {
  if (localPreviewUrl.value) return localPreviewUrl.value;

  if (typeof props.modelValue === "string" && props.modelValue) {
    return props.modelValue;
  }

  return null;
});

const fileName = computed(() => {
  if (props.modelValue instanceof File) {
    return props.modelValue.name;
  }

  if (typeof props.modelValue === "string" && props.modelValue) {
    const parts = props.modelValue.split("/");
    return parts[parts.length - 1];
  }

  return "";
});

watch(
  () => props.modelValue,
  (value) => {
    if (!(value instanceof File) && localPreviewUrl.value) {
      URL.revokeObjectURL(localPreviewUrl.value);
      localPreviewUrl.value = null;
    }
  }
);

function openFilePicker() {
  if (props.disabled) return;
  inputRef.value?.click();
}

function onChange(event) {
  const file = event.target.files?.[0] || null;

  if (localPreviewUrl.value) {
    URL.revokeObjectURL(localPreviewUrl.value);
    localPreviewUrl.value = null;
  }

  if (file) {
    localPreviewUrl.value = URL.createObjectURL(file);
  }

  emit("update:modelValue", file);
}

function clearFile() {
  if (localPreviewUrl.value) {
    URL.revokeObjectURL(localPreviewUrl.value);
    localPreviewUrl.value = null;
  }

  if (inputRef.value) {
    inputRef.value.value = "";
  }

  emit("update:modelValue", null);
}

onBeforeUnmount(() => {
  if (localPreviewUrl.value) {
    URL.revokeObjectURL(localPreviewUrl.value);
  }
});
</script>