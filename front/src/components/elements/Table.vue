<template>
  <div class="w-full overflow-x-auto">
    <table class="min-w-full border-separate border-spacing-0">
      <thead class="bg-gray-50">
        <tr>
          <th
            v-for="header in headers"
            :key="header.key"
            class="px-4 py-2 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 border-b border-gray-200"
          >
            {{ header.label }}
          </th>

          <th
            v-if="tableActions?.length"
            class="px-4 py-2 text-right text-xs font-semibold uppercase tracking-wide text-gray-500 border-b border-gray-200"
          >
            Ações
          </th>
        </tr>
      </thead>

      <tbody>
        <tr
          v-for="(row, rowIndex) in rows"
          :key="rowIndex"
          class="hover:bg-gray-50"
        >
          <template v-for="(cell, colIndex) in row" :key="colIndex">
            <td
              v-if="colIndex !== 'uuid'"
              class="px-4 py-2 border-b border-gray-100 text-sm text-gray-700"
            >
              <slot :name="`column-${colIndex}`" :row="row">
                <template v-if="colIndex === 'is_active'">
                  <span
                    v-if="cell === true"
                    class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700"
                  >
                    <span class="mr-2 h-2 w-2 rounded-full bg-green-600"></span>
                    Ativo
                  </span>

                  <span
                    v-else
                    class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700"
                  >
                    <span class="mr-2 h-2 w-2 rounded-full bg-red-600"></span>
                    Inativo
                  </span>
                </template>

                <template v-else-if="colIndex === 'created_at' || colIndex === 'updated_at'">
                  {{ formatDateTime(cell) }}
                </template>

                <template v-else>
                  {{ cell }}
                </template>
              </slot>
            </td>
          </template>

          <td
            v-if="tableActions && tableActions.length"
            class="px-4 py-2 border-b border-gray-100 text-sm"
          >
            <div class="flex justify-end gap-2">
              <slot name="tableActions" :row="row">
                <template
                  v-for="(tableAction, actionIndex) in tableActions"
                  :key="actionIndex"
                >
                  <Button
                    v-if="tableAction.visible === undefined || tableAction.visible(row)"
                    :action="tableAction.action"
                    :variant="tableAction.variant || 'secondary'"
                    :label="tableAction.label"
                    :icon="tableAction.icon"
                    @click="() => tableAction.onClick(row)"
                    size="xs"
                  />
                </template>
              </slot>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { formatDateTime } from "@/utils/date";

const props = defineProps({
  headers: { type: Array, required: true },
  rows: { type: Array, required: true },
  tableActions: { type: Array, default: () => [] },
});
</script>
