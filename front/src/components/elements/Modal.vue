<template>
  <div
    v-if="isVisible"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
    @click.self="closeModal"
  >
    <div
      :class="[
        'bg-white rounded-lg shadow-lg transition-transform transform',
        sizeClass,
        'max-h-screen overflow-y-auto'
      ]"
    >
      <!-- Header -->
      <header class="flex justify-between items-center border-b px-6 py-4">
        <h2 class="text-lg font-semibold text-gray-800">{{ title }}</h2>
        <button @click="closeModal" class="text-gray-500 hover:text-gray-800 focus:outline-none">
          <span aria-hidden="true" class="text-xl">&times;</span>
        </button>
      </header>

      <!-- Content -->
      <div class="p-6">
        <slot name="content">
          <p class="text-gray-600">Você pode passar conteúdo aqui!</p>
        </slot>
      </div>

      <!-- Footer -->
      <footer v-if="showFooter" class="border-t px-6 py-4 flex justify-end space-x-3">
        <slot name="footer">
          <button
            @click="closeModal"
            class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 focus:outline-none"
          >
            Cancelar
          </button>
          <button
            @click="$emit('confirm')"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none"
          >
            Confirmar
          </button>
        </slot>
      </footer>
    </div>
  </div>
</template>

<script>
import { computed, defineComponent, watch } from "vue";

export default defineComponent({
  name: "Modal",
  props: {
    title: {
      type: String,
      default: "Título do Modal",
    },
    isVisible: {
      type: Boolean,
      required: true,
    },
    showFooter: {
      type: Boolean,
      default: true,
    },
    size: {
      type: String,
      default: "md", // Opções: 'sm', 'md', 'lg', 'xl'
    },
  },
  emits: ["update:isVisible", "confirm"],
  setup(props, { emit }) {
    const sizeClass = computed(() => {
      const sizeMapping = {
        sm: "w-full max-w-sm",
        md: "w-full max-w-md",
        lg: "w-full max-w-lg",
        xl: "w-full max-w-xl",
      };
      return sizeMapping[props.size] || "w-full max-w-md";
    });

    const closeModal = () => {
      emit("update:isVisible", false);
    };

    return {
      sizeClass,
      closeModal,
    };
  },
});
</script>
