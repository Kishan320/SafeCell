<script setup>
import { computed } from 'vue';

const props = defineProps({
  variant: {
    type: String,
    default: 'primary',
    validator: (value) =>
      ['primary', 'secondary', 'outline', 'ghost', 'danger', 'dark'].includes(value),
  },
  size: {
    type: String,
    default: 'md',
    validator: (value) => ['sm', 'md', 'lg'].includes(value),
  },
  type: {
    type: String,
    default: 'button',
  },
  disabled: {
    type: Boolean,
    default: false,
  },
  loading: {
    type: Boolean,
    default: false,
  },
  block: {
    type: Boolean,
    default: false,
  },
});

const variantClass = computed(() => {
  switch (props.variant) {
    case 'primary':
      return 'bg-[#C77D87] text-white hover:bg-[#B26772] border border-transparent';
    case 'dark':
      return 'bg-[#292323] text-white hover:bg-[#3F3636] border border-transparent';
    case 'secondary':
      return 'bg-[#F5E8E6] text-[#292323] hover:bg-[#EBD7D4] border border-transparent';
    case 'outline':
      return 'bg-white text-[#292323] border border-[#E4D3CF] hover:border-[#C77D87] hover:text-[#B26772]';
    case 'ghost':
      return 'bg-transparent text-[#292323] hover:bg-[#F9F2F0] border border-transparent';
    case 'danger':
      return 'bg-[#DC5656] text-white hover:bg-[#C24545] border border-transparent';
    default:
      return 'bg-[#C77D87] text-white hover:bg-[#B26772]';
  }
});

const sizeClass = computed(() => {
  switch (props.size) {
    case 'sm':
      return 'px-3.5 py-1.5 text-xs min-h-[34px]';
    case 'lg':
      return 'px-7 py-3 text-sm min-h-[46px]';
    default:
      return 'px-5 py-2.5 text-sm min-h-[40px]';
  }
});
</script>

<template>
  <button
    :type="type"
    :disabled="disabled || loading"
    class="inline-flex items-center justify-center gap-2 rounded-lg font-medium whitespace-nowrap shrink-0 transition-all duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#C77D87] disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
    :class="[variantClass, sizeClass, block ? 'w-full' : '']"
  >
    <span
      v-if="loading"
      class="w-4 h-4 rounded-full border-2 border-current border-t-transparent animate-spin"
      aria-hidden="true"
    />
    <slot />
  </button>
</template>
