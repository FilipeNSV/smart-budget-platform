<template>
  <button
    :type="type"
    :class="[
      baseClasses,
      sizeClass,
      variantClass,
      { 'opacity-50 cursor-not-allowed': loading || disabled },
    ]"
    :disabled="loading || disabled"
    @click="handleClick"
  >
    <span v-if="loading" class="mr-2 animate-spin">
      <svg class="w-4 h-4 text-current" fill="none" viewBox="0 0 24 24">
        <circle
          class="opacity-25"
          cx="12"
          cy="12"
          r="10"
          stroke-width="4"
        ></circle>
        <path
          class="opacity-75"
          fill="currentColor"
          d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
        ></path>
      </svg>
    </span>

    <fa-icon :icon="icon" v-if="icon" :class="label ? 'mr-1' : ''" />
    <slot v-if="label">{{ label }}</slot>
  </button>
</template>

<script>
import { defineComponent, computed } from "vue";

export default defineComponent({
  name: "Button",
  props: {
    label: { type: String, default: null },
    icon: { type: String, default: null },
    variant: { type: String, default: "primary" }, // primary, secondary, danger, success, warning
    size: { type: String, default: "md" }, // sm, md, lg
    loading: { type: Boolean, default: false },
    disabled: { type: Boolean, default: false },
    type: { type: String, default: "button" },
    // Mantém a prop por compatibilidade (mas não usa mais)
    action: { type: String, default: null },
  },
  emits: ["click"],
  setup(props, { emit }) {
    const baseClasses =
      "inline-flex items-center justify-center rounded-xl font-semibold cursor-pointer focus:outline-none transition active:scale-[0.99]";

    const sizeClass = computed(() => {
      const sizeMapping = {
        xs: "h-7 w-9 p-0 text-sm",
        sm: "px-4 py-2 text-sm",
        md: "px-5 py-2.5 text-sm",
        lg: "px-6 py-3 text-base",
      };
      return sizeMapping[props.size] || sizeMapping.md;
    });

    const variantClass = computed(() => {
      const variantMapping = {
        primary:
          "bg-[#3170DE] text-white hover:bg-[#2A5DC0] focus:ring-2 focus:ring-blue-200",
        secondary:
          "border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 focus:ring-2 focus:ring-gray-200",
        success:
          "bg-[#336659] text-white hover:bg-[#264d43] focus:ring-2 focus:ring-emerald-200",
        danger:
          "bg-[#CD0000] text-white hover:bg-[#980000] focus:ring-2 focus:ring-red-200",
        warning:
          "bg-[#FFAA1D] text-white hover:bg-[#cc8817] focus:ring-2 focus:ring-amber-200",
        info:
          "bg-sky-500 text-white hover:bg-sky-600 focus:ring-2 focus:ring-sky-200",
        dark:
          "bg-gray-800 text-white hover:bg-gray-900 focus:ring-2 focus:ring-gray-300",
        light:
          "bg-gray-100 text-gray-700 hover:bg-gray-200 focus:ring-2 focus:ring-gray-200",
        ghost:
          "bg-transparent text-gray-600 hover:bg-gray-100 focus:ring-2 focus:ring-gray-200",
        toggle:
          "bg-indigo-500 text-white hover:bg-indigo-600 focus:ring-2 focus:ring-indigo-200",
        teal:
          "bg-teal-500 text-white hover:bg-teal-600 focus:ring-2 focus:ring-teal-200",
        cyan:
          "bg-cyan-500 text-white hover:bg-cyan-600 focus:ring-2 focus:ring-cyan-200",
        rose:
          "bg-rose-500 text-white hover:bg-rose-600 focus:ring-2 focus:ring-rose-200",
        crimson:
          "bg-red-700 text-white hover:bg-red-800 focus:ring-2 focus:ring-red-300",
        pink:
          "bg-pink-500 text-white hover:bg-pink-600 focus:ring-2 focus:ring-pink-200",
      };
      return variantMapping[props.variant] || variantMapping.primary;
    });

    const handleClick = (event) => {
      if (!props.loading && !props.disabled) {
        emit("click", event);
      }
    };

    return {
      baseClasses,
      sizeClass,
      variantClass,
      handleClick,
    };
  },
});
</script>
