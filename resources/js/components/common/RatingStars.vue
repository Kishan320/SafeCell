<template>
  <div class="flex items-center gap-1">
    <div class="flex items-center gap-0.5">
      <Star
        v-for="i in 5"
        :key="i"
        class="w-4 h-4"
        :class="i <= Math.round(rating) ? 'fill-[#C77D87] text-[#C77D87]' : 'text-[#E3D5D2]'"
      />
    </div>
    <span v-if="showCount && count" class="text-xs text-[#726161] tabular-nums ml-1">({{ count }})</span>
    <span v-else-if="showValue" class="text-xs font-semibold text-[#292323] tabular-nums ml-1">{{ Number(rating).toFixed(1) }}</span>
  </div>
</template>

<script setup>
import { Star } from 'lucide-vue-next';

defineProps({
  rating: {
    type: [Number, String],
    default: 5.0,
  },
  count: {
    type: [Number, String],
    default: 0,
  },
  showCount: {
    type: Boolean,
    default: true,
  },
  showValue: {
    type: Boolean,
    default: false,
  },
});
</script>
