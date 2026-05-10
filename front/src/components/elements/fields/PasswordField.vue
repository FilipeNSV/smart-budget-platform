<template>
  <div class="relative w-full">
    <input
      :id="field?.name"
      :type="showPassword ? 'text' : 'password'"
      :value="modelValue"
      :placeholder="placeholder"
      :disabled="disabled"
      autocomplete="new-password"
      @input="onInput"
      class="w-full h-10 rounded-xl border border-gray-200 bg-white px-4 pr-12 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100 disabled:bg-gray-50 disabled:text-gray-500"
    />

    <button
      type="button"
      tabindex="-1"
      @click="toggleVisibility"
      class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600 transition"
    >
      <fa-icon :icon="showPassword ? 'eye-slash' : 'eye'" />
    </button>
  </div>
</template>

<script setup>
import { ref } from "vue";

const props = defineProps({
  field: { type: Object, required: true },
  modelValue: { type: [String, null], default: "" },
  disabled: { type: Boolean, default: false },
  placeholder: { type: String, default: "Digite a senha" },
});

const emit = defineEmits(["update:modelValue"]);

const showPassword = ref(false);

function toggleVisibility() {
  showPassword.value = !showPassword.value;
}

function onInput(event) {
  emit("update:modelValue", event.target.value);
}
</script>