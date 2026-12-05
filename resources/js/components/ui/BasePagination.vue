<script setup>
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';

defineProps({
  currentPage: {
    type: Number,
    required: true,
  },
  totalPages: {
    type: Number,
    required: true,
  },
  totalItems: {
    type: Number,
    required: true,
  },
});

const emit = defineEmits(['update:page']);
</script>

<template>
  <div
    v-if="totalPages > 1"
    class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-[#F0E4E2]"
  >
    <p class="text-xs text-[#726161] tabular-nums">
      Page {{ currentPage }} of {{ totalPages }} · {{ totalItems }} total items
    </p>
    <div class="flex items-center gap-1.5">
      <button
        type="button"
        :disabled="currentPage <= 1"
        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg border border-[#E6D6D3] bg-white text-[#292323] hover:border-[#C77D87] disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
        @click="emit('update:page', currentPage - 1)"
      >
        <ChevronLeft class="w-3.5 h-3.5" />
        Prev
      </button>
      <button
        v-for="page in totalPages"
        :key="page"
        type="button"
        class="min-w-[32px] h-8 px-2 text-xs font-medium rounded-lg border tabular-nums transition-colors cursor-pointer"
        :class="
          page === currentPage
            ? 'bg-[#292323] text-white border-[#292323]'
            : 'bg-white text-[#292323] border-[#E6D6D3] hover:border-[#C77D87]'
        "
        @click="emit('update:page', page)"
      >
        {{ page }}
      </button>
      <button
        type="button"
        :disabled="currentPage >= totalPages"
        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg border border-[#E6D6D3] bg-white text-[#292323] hover:border-[#C77D87] disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
        @click="emit('update:page', currentPage + 1)"
      >
        Next
        <ChevronRight class="w-3.5 h-3.5" />
      </button>
    </div>
  </div>
</template>
