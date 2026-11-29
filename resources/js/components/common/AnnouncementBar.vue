<template>
  <div class="gradient-primary text-primary-foreground text-xs py-2 px-4 transition-all">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
      <!-- Announcement Text -->
      <div class="flex-1 text-center font-medium tracking-wide flex items-center justify-center space-x-2">
        <span class="inline-block w-2 h-2 rounded-full bg-white/70 animate-pulse"></span>
        <span>{{ announcement }}</span>
      </div>
      <!-- Helpful Links -->
      <div class="hidden md:flex items-center space-x-4 text-[11px] text-primary-foreground/70">
        <router-link to="/about" class="hover:text-primary-foreground transition">Our Science</router-link>
        <span>•</span>
        <router-link to="/contact" class="hover:text-primary-foreground transition">Consult Skincare Advisor</router-link>
        <span>•</span>
        <router-link to="/policies/shipping" class="hover:text-primary-foreground transition">Track Order</router-link>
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
