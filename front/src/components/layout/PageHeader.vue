<template>
  <div class="flex items-start justify-between gap-4 -mt-2">
    <div>
      <h1 class="text-3xl font-bold text-gray-900">{{ title }}</h1>
      <p v-if="description" class="mt-1 text-sm text-gray-500">
        {{ description }}
      </p>
    </div>

    <div v-if="badge" class="flex items-center gap-2">
      <span
        class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold"
        :class="badgeClass"
      >
        <span class="mr-2 h-2 w-2 rounded-full" :class="dotClass"></span>
        {{ badge.text }}
      </span>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
  title: { type: String, required: true },
  description: { type: String, default: "" },

  /**
   * badge: { text: string, tone?: 'neutral'|'info'|'success'|'danger'|'warning' }
   */
  badge: {
    type: Object,
    default: null,
  },
});

const tone = computed(() => props.badge?.tone || "neutral");

const badgeClass = computed(() => {
  const mapping = {
    neutral: "bg-gray-100 text-gray-700",
    info: "bg-blue-50 text-blue-700",
    success: "bg-green-100 text-green-700",
    danger: "bg-red-100 text-red-700",
    warning: "bg-amber-100 text-amber-700",
  };
  return mapping[tone.value] || mapping.neutral;
});

const dotClass = computed(() => {
  const mapping = {
    neutral: "bg-gray-500",
    info: "bg-blue-600",
    success: "bg-green-600",
    danger: "bg-red-600",
    warning: "bg-amber-600",
  };
  return mapping[tone.value] || mapping.neutral;
});
</script>
