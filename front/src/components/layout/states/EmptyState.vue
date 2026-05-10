<template>
  <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 text-center">
    <p class="text-sm font-semibold text-gray-900">{{ title }}</p>
    <p v-if="message" class="mt-1 text-sm text-gray-500">{{ message }}</p>

    <div v-if="$slots.actions" class="mt-4 flex justify-center">
      <slot name="actions" />
    </div>
  </div>
</template>

<script setup>
defineProps({
  title: { type: String, default: "Nenhum registro encontrado" },
  message: { type: String, default: "" },
});
</script>
