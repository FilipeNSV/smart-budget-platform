<template>
  <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
    <div class="animate-pulse space-y-4">
      <div class="h-5 w-48 rounded bg-gray-200"></div>

      <div class="grid grid-cols-1 gap-3">
        <div v-for="i in lines" :key="i" class="h-10 rounded-xl bg-gray-100"></div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  lines: { type: Number, default: 6 },
});
</script>
