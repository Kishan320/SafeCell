<template>
  <div class="bg-[#292323] text-[#FAF2F0] text-xs py-2 px-4 relative transition-all">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
      <!-- Announcement Text -->
      <div class="flex-1 text-center font-medium tracking-wide flex items-center justify-center space-x-2">
        <span class="inline-block w-1.5 h-1.5 rounded-full bg-[#E8BFC3] animate-pulse"></span>
        <span class="truncate">{{ announcement }}</span>
      </div>
      <!-- Helpful Links -->
      <div class="hidden md:flex items-center space-x-4 text-[11px] text-[#C8B8B8]">
        <router-link to="/about" class="hover:text-white transition-colors">Our Science</router-link>
        <span class="text-[#6B5E5E]">•</span>
        <router-link to="/contact" class="hover:text-white transition-colors">Consult Skincare Advisor</router-link>
        <span class="text-[#6B5E5E]">•</span>
        <router-link to="/policies/shipping" class="hover:text-white transition-colors">Track Order</router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import websiteService from '@/services/websiteService';

const announcement = ref('Free Express Shipping on Orders Above ₹499 | Use Code SAFECELL10 for 10% OFF');

onMounted(async () => {
  try {
    const res = await websiteService.getSettings();
    if (res.success && res.data?.announcement_bar) {
      announcement.value = res.data.announcement_bar;
    }
  } catch (err) {
    // Keep fallback
  }
});
</script>
