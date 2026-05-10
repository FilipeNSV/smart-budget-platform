<template>
  <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
    <div class="border-b border-gray-100 px-5 py-4">
      <div class="flex items-start justify-between gap-3">
        <div>
          <h3 class="text-lg font-semibold text-gray-900">
            {{ title }}
          </h3>
          <p v-if="subtitle" class="mt-1 text-sm text-gray-500">
            {{ subtitle }}
          </p>
        </div>

        <span
          class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600"
        >
          Ranking
        </span>
      </div>
    </div>

    <div class="p-5">
      <div v-if="!normalizedItems.length" class="py-10 text-center text-sm text-gray-400">
        Nenhum dado disponível para o período selecionado.
      </div>

      <div v-else class="space-y-3">
        <div
          v-for="(item, index) in normalizedItems"
          :key="`${item.label}-${index}`"
          class="rounded-xl border border-gray-100 bg-gray-50/60 px-3 py-2"
        >
          <div class="mb-2 flex items-center justify-between gap-3">
            <div class="min-w-0">
              <p
                class="truncate text-sm font-medium text-gray-900"
                :title="item.label"
              >
                {{ item.label }}
              </p>
            </div>

            <div class="shrink-0 text-sm font-semibold text-gray-700">
              {{ formatValue(item.value) }}
            </div>
          </div>

          <div class="h-2 overflow-hidden rounded-full bg-gray-200">
            <div
              class="h-full rounded-full bg-blue-500 transition-all"
              :style="{ width: `${item.percentage}%` }"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";

/** [INTRODUCED] Dedicated ranking-style bar card for long labels. */
const props = defineProps({
  title: { type: String, required: true },
  subtitle: { type: String, default: "" },
  items: { type: Array, default: () => [] },
  valueType: { type: String, default: "number" },
});

const normalizedItems = computed(() => {
  const list = Array.isArray(props.items) ? props.items : [];

  const parsed = list.map((item) => ({
    label: String(item?.label ?? "—"),
    value: Number(item?.value ?? item?.total ?? item?.amount ?? 0),
  }));

  const max = Math.max(...parsed.map((item) => item.value), 0);

  return parsed.map((item) => ({
    ...item,
    percentage: max > 0 ? (item.value / max) * 100 : 0,
  }));
});

function formatValue(value) {
  if (props.valueType === "currency") {
    return new Intl.NumberFormat("pt-BR", {
      style: "currency",
      currency: "BRL",
    }).format(Number(value || 0));
  }

  if (props.valueType === "percentage") {
    return `${Number(value || 0).toLocaleString("pt-BR", {
      minimumFractionDigits: 0,
      maximumFractionDigits: 2,
    })}%`;
  }

  return Number(value || 0).toLocaleString("pt-BR");
}
</script>