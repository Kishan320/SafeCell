<script setup>
import { ref, watch } from 'vue';
import { Sparkles } from 'lucide-vue-next';

const props = defineProps({
  src: {
    type: String,
    default: '',
  },
  alt: {
    type: String,
    required: true,
  },
  aspectClass: {
    type: String,
    default: 'aspect-[4/3]',
  },
  imgClass: {
    type: String,
    default: '',
  },
});

const hasError = ref(false);

watch(
  () => props.src,
  () => {
    hasError.value = false;
  },
);
</script>

<template>
  <div
    class="relative overflow-hidden bg-[#F7EEEB] select-none"
    :class="aspectClass"
  >
    <img
      v-if="src && !hasError"
      :src="src"
      :alt="alt"
      referrerPolicy="no-referrer"
      loading="lazy"
      class="w-full h-full object-cover"
      :class="imgClass"
      @error="hasError = true"
    />
    <div
      v-else
      class="w-full h-full flex flex-col items-center justify-center p-6 text-center bg-gradient-to-br from-[#F9F2F0] via-[#F4E6E3] to-[#EDD9D6]"
    >
      <Sparkles class="w-6 h-6 text-[#C77D87] mb-2" />
      <span class="font-serif text-base font-medium text-[#292323] line-clamp-2">{{ alt }}</span>
    </div>
  </div>
</template>
