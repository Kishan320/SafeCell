<script setup>
import { computed } from 'vue';

const props = defineProps({
  tone: {
    type: String,
    default: 'neutral',
    validator: (value) => ['neutral', 'success', 'warning', 'danger', 'accent'].includes(value),
  },
});

const toneClasses = computed(() => {
  switch (props.tone) {
    case 'success':
      return 'text-[#1E7A5A] bg-[#ECF8F3] border-[#CBEAD9]';
    case 'warning':
      return 'text-[#9A6310] bg-[#FDF6E9] border-[#F2DCB1]';
    case 'danger':
      return 'text-[#B83B3B] bg-[#FDEFEF] border-[#F5CCCC]';
    case 'accent':
      return 'text-[#9F5560] bg-[#FDF1F3] border-[#EFCFD4]';
    default:
      return 'text-[#5C4E4E] bg-[#F8F3F2] border-[#E9DEDA]';
  }
});
</script>

<template>
  <span
    class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded border whitespace-nowrap shrink-0"
    :class="toneClasses"
  >
    <slot />
  </span>
</template>
