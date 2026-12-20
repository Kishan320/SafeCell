<template>
  <div class="bg-[#26201E] text-[#F7F1EB] text-[11px] sm:text-xs py-2 px-4 relative border-b border-[#C29D57]/25">
    <div class="max-w-7xl mx-auto flex justify-between items-center gap-4">
      <div class="flex-1 text-center md:text-left font-medium tracking-[0.04em] flex items-center justify-center md:justify-start gap-2 min-w-0">
        <span class="inline-block w-1.5 h-1.5 rounded-full bg-[#C29D57] shrink-0"></span>
        <span class="truncate">{{ announcement }}</span>
      </div>
      <div class="hidden md:flex items-center gap-4 text-[11px] text-[#D9CEC5] shrink-0">
        <router-link to="/#ingredients" class="hover:text-[#DFC690] transition-colors">Formula</router-link>
        <span class="text-[#C29D57]/60">•</span>
        <router-link to="/contact" class="hover:text-[#DFC690] transition-colors">Concierge</router-link>
        <span class="text-[#C29D57]/60">•</span>
        <router-link to="/shipping-policy" class="hover:text-[#DFC690] transition-colors">Free Delivery</router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import websiteService from '@/services/websiteService';

const announcement = ref('FREE Delivery on All 3 Packs | Pack of 1 ₹399 • Pack of 2 ₹612 • Pack of 3 ₹799 | Extra 10% OFF: SAFECELL10');

onMounted(async () => {
  try {
    const res = await websiteService.getSettings();
    if (res.success && res.data?.announcement_bar) {
      announcement.value = res.data.announcement_bar;
    }
  } catch {
    // Keep fallback
  }
});
</script>
