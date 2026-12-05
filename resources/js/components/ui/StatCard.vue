<script setup>
defineProps({
  label: {
    type: String,
    required: true,
  },
  value: {
    type: [String, Number],
    required: true,
  },
  sublabel: {
    type: String,
    default: '',
  },
  delta: {
    type: String,
    default: '',
  },
  deltaPositive: {
    type: Boolean,
    default: true,
  },
  icon: {
    type: null,
    default: null,
  },
});
</script>

<template>
  <div class="rounded-xl bg-white border border-[#F0E4E2] p-5 flex flex-col justify-between gap-3 transition-colors hover:border-[#E2CBC7]">
    <div class="flex items-start justify-between gap-3">
      <span class="text-xs font-medium text-[#726161]">{{ label }}</span>
      <div
        v-if="icon"
        class="w-9 h-9 rounded-lg bg-[#FDF5F3] text-[#C77D87] flex items-center justify-center shrink-0"
      >
        <component :is="icon" class="w-4 h-4" />
      </div>
    </div>
    <div>
      <p class="text-2xl font-semibold text-[#292323] tabular-nums tracking-tight">{{ value }}</p>
      <div class="mt-1.5 flex items-center gap-2 text-xs">
        <span
          v-if="delta"
          class="font-medium tabular-nums"
          :class="deltaPositive ? 'text-[#26966F]' : 'text-[#DC5656]'"
        >
          {{ delta }}
        </span>
        <span v-if="sublabel" class="text-[#726161] truncate">{{ sublabel }}</span>
      </div>
    </div>
  </div>
</template>
