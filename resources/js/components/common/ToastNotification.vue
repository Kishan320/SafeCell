<template>
  <div class="fixed bottom-6 right-6 z-[60] flex flex-col gap-2.5 max-w-md w-[calc(100vw-3rem)] pointer-events-none" aria-live="polite">
    <transition-group
      enter-active-class="transform ease-out duration-300 transition"
      enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
      enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
      leave-active-class="transition ease-in duration-100"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-for="toast in toastStore.toasts"
        :key="toast.id"
        class="max-w-md w-full pointer-events-auto flex items-start gap-3 rounded-xl bg-white border border-[#F0E4E2] shadow-lg px-4 py-3.5 text-sm text-[#292323]"
      >
        <CheckCircle2 v-if="toast.type === 'success'" class="w-5 h-5 text-[#26966F] shrink-0 mt-0.5" />
        <AlertCircle v-else-if="toast.type === 'error'" class="w-5 h-5 text-[#DC5656] shrink-0 mt-0.5" />
        <AlertTriangle v-else-if="toast.type === 'warning'" class="w-5 h-5 text-[#C98722] shrink-0 mt-0.5" />
        <Info v-else class="w-5 h-5 text-[#C77D87] shrink-0 mt-0.5" />
        <div class="flex-1 min-w-0">
          <p class="font-medium text-[#292323] leading-snug">{{ toast.message }}</p>
        </div>
        <button
          @click="toastStore.remove(toast.id)"
          aria-label="Dismiss notification"
          class="p-1 text-[#726161] hover:text-[#292323] transition-colors cursor-pointer"
        >
          <X class="w-4 h-4" />
        </button>
      </div>
    </transition-group>
  </div>
</template>

<script setup>
import { useToastStore } from '@/stores/toastStore';
import { AlertCircle, AlertTriangle, CheckCircle2, Info, X } from 'lucide-vue-next';

const toastStore = useToastStore();
</script>
