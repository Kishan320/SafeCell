<script setup>
defineProps({
  label: {
    type: String,
    default: 'Loading...',
  },
});
</script>

<template>
  <div class="flex flex-col items-center justify-center py-12 gap-3" role="status">
    <div class="w-7 h-7 rounded-full border-2 border-[#E8BFC3] border-t-[#C77D87] animate-spin" />
    <span class="text-xs text-[#726161]">{{ label }}</span>
  </div>
</template>
