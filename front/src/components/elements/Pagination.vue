<template>
  <div class="flex items-center justify-between">
    <!-- Navegação -->
    <div class="flex space-x-2">
      <!-- Primeira -->
      <Button
        variant="secondary"
        icon="angles-left"
        size="sm"
        :disabled="currentPage === 1"
        @click="first"
      />

      <!-- Anterior -->
      <Button
        variant="secondary"
        icon="angle-left"
        size="sm"
        :disabled="currentPage === 1"
        @click="prev"
      />

      <!-- Próxima -->
      <Button
        variant="secondary"
        icon="angle-right"
        size="sm"
        :disabled="currentPage >= totalPages"
        @click="next"
      />

      <!-- Última -->
      <Button
        variant="secondary"
        icon="angles-right"
        size="sm"
        :disabled="currentPage >= totalPages"
        @click="last"
      />
    </div>

    <!-- Info -->
    <div class="text-sm text-gray-600">
      Página
      <span class="font-semibold text-gray-900">{{ currentPage }}</span>
      de
      <span class="font-semibold text-gray-900">{{ totalPages }}</span>
      <span class="mx-1 text-gray-400">·</span>
      <span class="font-semibold text-gray-900">
        {{ totalCount }} registros
      </span>
    </div>
  </div>
</template>

<script setup>
import { defineProps, defineEmits } from "vue";

const props = defineProps({
  currentPage: { type: Number, required: true },
  totalPages: { type: Number, required: true },
  totalCount: { type: Number, required: true },
});

const emit = defineEmits(["update:page"]);

function next() {
  if (props.currentPage < props.totalPages) {
    emit("update:page", props.currentPage + 1);
  }
}

function prev() {
  if (props.currentPage > 1) {
    emit("update:page", props.currentPage - 1);
  }
}

function first() {
  if (props.currentPage !== 1) {
    emit("update:page", 1);
  }
}

function last() {
  if (props.currentPage !== props.totalPages) {
    emit("update:page", props.totalPages);
  }
}
</script>
