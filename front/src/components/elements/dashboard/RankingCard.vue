<template>
  <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
    <div class="border-b border-gray-100 px-5 py-4">
      <h3 class="text-lg font-semibold text-gray-900">
        {{ title }}
      </h3>
      <p v-if="subtitle" class="mt-1 text-sm text-gray-500">
        {{ subtitle }}
      </p>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-100">
        <thead class="bg-gray-50">
          <tr>
            <th
              v-for="header in headers"
              :key="header.key"
              class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.08em] text-gray-500"
            >
              {{ header.label }}
            </th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-100 bg-white">
          <tr v-if="!rows.length">
            <td
              :colspan="headers.length"
              class="px-4 py-10 text-center text-sm text-gray-400"
            >
              Nenhum dado disponível.
            </td>
          </tr>

          <tr
            v-for="(row, rowIndex) in rows"
            :key="row.uuid || rowIndex"
            class="transition hover:bg-gray-50"
          >
            <td
              v-for="header in headers"
              :key="`${row.uuid || rowIndex}-${header.key}`"
              class="px-4 py-4 text-sm text-gray-700 whitespace-nowrap"
            >
              <span :class="resolveCellClass(header.key)">
                {{ formatCell(row[header.key], header.key) }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
/** [INTRODUCED] Ranking card props. */
defineProps({
  title: { type: String, required: true },
  subtitle: { type: String, default: "" },
  headers: { type: Array, default: () => [] },
  rows: { type: Array, default: () => [] },
});

/** [INTRODUCED] Semantic cell formatter for ranking tables. */
function formatCell(value, key) {
  if (value === null || value === undefined || value === "") {
    return "—";
  }

  if (["amount", "final_price"].includes(key)) {
    return new Intl.NumberFormat("pt-BR", {
      style: "currency",
      currency: "BRL",
    }).format(Number(value || 0));
  }

  if (key === "area") {
    return `${Number(value || 0).toLocaleString("pt-BR", {
      minimumFractionDigits: 0,
      maximumFractionDigits: 2,
    })} m²`;
  }

  if (key === "margin") {
    return `${Number(value || 0).toLocaleString("pt-BR", {
      minimumFractionDigits: 0,
      maximumFractionDigits: 2,
    })}%`;
  }

  if (typeof value === "number") {
    return value.toLocaleString("pt-BR");
  }

  return String(value);
}

/** [INTRODUCED] Highlight value and margin cells. */
function resolveCellClass(key) {
  if (key === "margin") {
    return "font-semibold text-green-700";
  }

  if (["amount", "final_price"].includes(key)) {
    return "font-semibold text-gray-900";
  }

  if (key === "name" || key === "project_name") {
    return "font-medium text-gray-900";
  }

  return "";
}
</script>