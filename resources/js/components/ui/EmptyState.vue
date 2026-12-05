<script setup>
import { PackageOpen } from 'lucide-vue-next';

defineProps({
  title: {
    type: String,
    required: true,
  },
  description: {
    type: String,
    required: true,
  },
});
</script>

<template>
  <div class="flex flex-col items-center justify-center text-center py-14 px-6 rounded-xl border border-dashed border-[#E6D6D3] bg-white">
    <div class="w-12 h-12 rounded-full bg-[#F9F2F0] flex items-center justify-center text-[#C77D87] mb-4">
      <slot name="icon">
        <PackageOpen class="w-6 h-6" />
      </slot>
    </div>
    <h3 class="font-serif text-2xl font-semibold text-[#292323]">{{ title }}</h3>
    <p class="text-sm text-[#726161] max-w-md mt-2 leading-relaxed">{{ description }}</p>
    <div v-if="$slots.action" class="mt-6">
      <slot name="action" />
    </div>
  </div>
</template>
