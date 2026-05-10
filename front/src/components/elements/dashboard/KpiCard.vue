<template>
  <div
    class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
  >
    <div class="flex items-start justify-between gap-3">
      <div class="min-w-0">
        <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-500">
          {{ label }}
        </p>

        <p class="mt-2 text-2xl font-bold tracking-tight text-gray-900 break-words leading-tight">
          {{ formattedValue }}
        </p>

        <p v-if="description" class="mt-1.5 text-xs text-gray-500">
          {{ description }}
        </p>
      </div>

      <div
        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl"
        :class="iconWrapperClass"
      >
        <fa-icon v-if="icon" :icon="icon" class="text-base" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";

/** [UPDATED] Standard KPI card props. */
const props = defineProps({
  label: { type: String, required: true },
  value: { type: [String, Number], default: 0 },
  type: { type: String, default: "text" },
  description: { type: String, default: "" },
  icon: { type: String, default: "" },
  tone: { type: String, default: "blue" },
});

/** [UPDATED] Format KPI values by semantic type. */
const formattedValue = computed(() => {
  const value = props.value ?? 0;

  if (props.type === "currency") {
    return new Intl.NumberFormat("pt-BR", {
      style: "currency",
      currency: "BRL",
    }).format(Number(value || 0));
  }

  if (props.type === "currency_per_square_meter") {
    const money = new Intl.NumberFormat("pt-BR", {
      style: "currency",
      currency: "BRL",
    }).format(Number(value || 0));

    return `${money}/m²`;
  }

  if (props.type === "percentage") {
    return `${Number(value || 0).toLocaleString("pt-BR", {
      minimumFractionDigits: 0,
      maximumFractionDigits: 2,
    })}%`;
  }

  if (typeof value === "number") {
    return value.toLocaleString("pt-BR");
  }

  return value || "—";
});

/** [UPDATED] Tone styles for the icon badge. */
const iconWrapperClass = computed(() => {
  const map = {
    blue: "bg-blue-50 text-blue-600",
    green: "bg-green-50 text-green-600",
    yellow: "bg-yellow-50 text-yellow-700",
    purple: "bg-purple-50 text-purple-600",
    red: "bg-red-50 text-red-600",
    gray: "bg-gray-100 text-gray-600",
  };

  return map[props.tone] || map.blue;
});
</script>