<template>
  <div class="rounded-2xl border border-red-200 bg-red-50 p-6 text-red-700">
    <p class="font-semibold">{{ title }}</p>
    <p v-if="message" class="mt-1 text-sm opacity-90">{{ message }}</p>

    <div v-if="$slots.actions" class="mt-4">
      <slot name="actions" />
    </div>
  </div>
</template>

<script setup>
defineProps({
  title: { type: String, default: "Não foi possível carregar os dados." },
  message: { type: String, default: "" },
});
</script>
