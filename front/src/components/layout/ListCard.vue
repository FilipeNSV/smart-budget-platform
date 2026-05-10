<template>
  <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-visible">
    <!-- Header -->
    <div class="flex flex-col gap-3 px-6 py-3 bg-gray-50 border-b border-gray-200 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <p class="text-sm font-semibold text-gray-900">{{ title }}</p>
        <p v-if="subtitle" class="text-xs text-gray-500">{{ subtitle }}</p>
      </div>

      <div class="flex items-center gap-2">
        <slot name="actions" />
      </div>
    </div>

    <!-- Filters -->
    <div v-if="$slots.filters" class="px-6 py-3 border-b border-gray-200 bg-white">
      <slot name="filters" />
    </div>

    <!-- Content -->
    <div class="p-3">
      <slot />
    </div>

    <!-- Footer -->
    <div v-if="$slots.footer" class="px-6 py-3 border-t border-gray-200 bg-gray-50">
      <slot name="footer" />
    </div>
  </div>
</template>

<script setup>
defineProps({
  title: { type: String, required: true },
  subtitle: { type: String, default: "" },
});
</script>
