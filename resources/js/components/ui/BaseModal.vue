<script setup>
import { onMounted, onUnmounted, watch } from 'vue';
import { X } from 'lucide-vue-next';

const props = defineProps({
  open: {
    type: Boolean,
    required: true,
  },
  title: {
    type: String,
    default: '',
  },
  subtitle: {
    type: String,
    default: '',
  },
  size: {
    type: String,
    default: 'md',
    validator: (value) => ['sm', 'md', 'lg', 'xl'].includes(value),
  },
});

const emit = defineEmits(['close']);

function handleKeydown(event) {
  if (event.key === 'Escape' && props.open) {
    emit('close');
  }
}

watch(
  () => props.open,
  (isOpen) => {
    document.body.style.overflow = isOpen ? 'hidden' : '';
  },
);

onMounted(() => {
  window.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
  window.removeEventListener('keydown', handleKeydown);
  document.body.style.overflow = '';
});

const maxWidthMap = {
  sm: 'max-w-md',
  md: 'max-w-xl',
  lg: 'max-w-3xl',
  xl: 'max-w-5xl',
};
</script>

<template>
  <Teleport to="body">
    <div
      v-if="open"
      class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
      role="dialog"
      aria-modal="true"
    >
      <div
        class="fixed inset-0 bg-[#292323]/45 backdrop-blur-[2px] transition-opacity"
        @click="emit('close')"
      />
      <div
        class="relative z-10 w-full bg-white rounded-xl border border-[#F0E4E2] shadow-2xl max-h-[90vh] flex flex-col overflow-hidden"
        :class="maxWidthMap[size]"
      >
        <div
          v-if="title || $slots.header"
          class="flex items-start justify-between gap-4 px-6 py-4 border-b border-[#F0E4E2] shrink-0"
        >
          <div>
            <slot name="header">
              <h3 class="font-serif text-2xl font-semibold text-[#292323] leading-tight">
                {{ title }}
              </h3>
              <p v-if="subtitle" class="text-xs text-[#726161] mt-1">{{ subtitle }}</p>
            </slot>
          </div>
          <button
            type="button"
            aria-label="Close modal"
            class="p-2 -mr-2 rounded-lg text-[#726161] hover:text-[#292323] hover:bg-[#F9F2F0] transition-colors cursor-pointer"
            @click="emit('close')"
          >
            <X class="w-5 h-5" />
          </button>
        </div>

        <div class="px-6 py-5 overflow-y-auto flex-1">
          <slot />
        </div>

        <div
          v-if="$slots.footer"
          class="px-6 py-4 border-t border-[#F0E4E2] bg-[#FFF9F7] flex items-center justify-end gap-3 shrink-0"
        >
          <slot name="footer" />
        </div>
      </div>
    </div>
  </Teleport>
</template>
