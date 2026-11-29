<template>
  <div class="fixed bottom-6 right-6 z-50 flex flex-col space-y-2 pointer-events-none">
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
        class="max-w-md w-full bg-primary text-primary-foreground shadow-xl rounded-xl pointer-events-auto flex items-center p-4 border border-primary/20"
      >
        <div class="flex-shrink-0 mr-3">
          <span v-if="toast.type === 'success'" class="w-6 h-6 rounded-full bg-positive-bg text-positive flex items-center justify-center text-sm font-bold">✓</span>
          <span v-else-if="toast.type === 'error'" class="w-6 h-6 rounded-full bg-danger-bg text-danger flex items-center justify-center text-sm font-bold">✕</span>
          <span v-else class="w-6 h-6 rounded-full bg-warning-bg text-warning flex items-center justify-center text-sm font-bold">ℹ</span>
        </div>
        <div class="flex-1 text-sm font-medium pr-2">
          {{ toast.message }}
        </div>
        <button
          @click="toastStore.remove(toast.id)"
          class="text-primary-foreground/60 hover:text-primary-foreground transition text-xs uppercase tracking-wider font-semibold"
        >
          ✕
        </button>
      </div>
    </transition-group>
  </div>
</template>

<script setup>
import { useToastStore } from '@/stores/toastStore';
const toastStore = useToastStore();
</script>
