<template>
  <footer class="bg-[#231E1E] text-[#E6D9D6] border-t border-[#362E2E] pt-14 pb-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <!-- Top Newsletter Callout -->
      <div class="pb-12 mb-12 border-b border-[#3A3131] grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        <div>
          <span class="text-[11px] uppercase tracking-[0.2em] text-[#E8BFC3] font-medium">Join The SafeCell Ritual</span>
          <h3 class="font-serif text-2xl sm:text-3xl font-semibold mt-2 text-white">
            Receive 10% off your first skincare order
          </h3>
          <p class="text-[#BCAEAA] text-sm mt-2 max-w-lg leading-relaxed">
            Be the first to experience new dermatological innovations, cellular health masterclasses, and private promotions.
          </p>
        </div>
        <div>
          <form @submit.prevent="handleNewsletter" class="flex flex-col sm:flex-row gap-3">
            <input
              v-model="emailInput"
              type="email"
              required
              placeholder="Enter your email address"
              class="flex-1 bg-white/5 border border-[#4A3F3F] rounded-lg px-5 py-3 text-sm text-white placeholder-[#9C8D89] focus:outline-none focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/30 transition"
            />
            <button
              type="submit"
              :disabled="loading"
              class="px-8 py-3 rounded-lg bg-[#C77D87] text-white font-medium text-sm hover:bg-[#B26772] transition-colors disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap cursor-pointer"
            >
              {{ loading ? 'Subscribing...' : 'Subscribe' }}
            </button>
          </form>
          <p v-if="successMsg" class="text-[#7FD3B4] text-xs mt-2">{{ successMsg }}</p>
        </div>
      </div>

      <!-- Links Grid -->
      <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-10 pb-12">
        <!-- Brand Info -->
        <div class="col-span-2 space-y-4">
          <router-link to="/" class="font-serif text-2xl font-semibold tracking-[0.16em] text-white inline-block">
            SAFECELL
          </router-link>
          <p class="text-[#BCAEAA] text-xs sm:text-sm leading-relaxed max-w-sm">
            SafeCell pioneers cellular barrier restoration with dermatologically proven, biomimetic skincare essentials designed for confidence and everyday radiance.
          </p>
          <div class="flex flex-wrap gap-2 text-[11px] text-[#C8BAB6]">
            <span class="px-2.5 py-1 rounded-full bg-white/5 border border-[#4A3F3F]">Cruelty-Free</span>
            <span class="px-2.5 py-1 rounded-full bg-white/5 border border-[#4A3F3F]">Derm Tested</span>
            <span class="px-2.5 py-1 rounded-full bg-white/5 border border-[#4A3F3F]">Clean Actives</span>
          </div>
        </div>

        <!-- Shop by Category -->
        <div>
          <h4 class="font-serif text-lg font-semibold text-white mb-4">Shop Formulas</h4>
          <ul class="space-y-2.5 text-xs sm:text-sm text-[#C8BAB6]">
            <li><router-link to="/shop?category=face-serum" class="hover:text-white transition-colors">Cellular Serums</router-link></li>
            <li><router-link to="/shop?category=moisturizer" class="hover:text-white transition-colors">Moisture Creams</router-link></li>
            <li><router-link to="/shop?category=sunscreen" class="hover:text-white transition-colors">Invisible SPF 50+</router-link></li>
            <li><router-link to="/shop?category=face-wash" class="hover:text-white transition-colors">Cleansers</router-link></li>
            <li><router-link to="/shop?category=body-lotion" class="hover:text-white transition-colors">Body Lotions</router-link></li>
            <li><router-link to="/shop?category=lip-balm" class="hover:text-white transition-colors">Lip Treatments</router-link></li>
          </ul>
        </div>

        <!-- About SafeCell -->
        <div>
          <h4 class="font-serif text-lg font-semibold text-white mb-4">The Science</h4>
          <ul class="space-y-2.5 text-xs sm:text-sm text-[#C8BAB6]">
            <li><router-link to="/about" class="hover:text-white transition-colors">About SafeCell</router-link></li>
            <li><router-link to="/about" class="hover:text-white transition-colors">Our Clinical Philosophy</router-link></li>
            <li><router-link to="/contact" class="hover:text-white transition-colors">Skincare Concierge</router-link></li>
            <li><router-link to="/shop" class="hover:text-white transition-colors">All Products</router-link></li>
            <li><router-link to="/login" class="hover:text-white transition-colors">Member Portal</router-link></li>
          </ul>
        </div>

        <!-- Customer Care & Policies -->
        <div>
          <h4 class="font-serif text-lg font-semibold text-white mb-4">Care &amp; Legal</h4>
          <ul class="space-y-2.5 text-xs sm:text-sm text-[#C8BAB6]">
            <li><router-link to="/contact" class="hover:text-white transition-colors">Contact Us</router-link></li>
            <li><router-link to="/policies/shipping" class="hover:text-white transition-colors">Shipping Policy</router-link></li>
            <li><router-link to="/policies/refund" class="hover:text-white transition-colors">Return &amp; Refunds</router-link></li>
            <li><router-link to="/policies/privacy" class="hover:text-white transition-colors">Privacy Policy</router-link></li>
            <li><router-link to="/policies/terms" class="hover:text-white transition-colors">Terms of Service</router-link></li>
          </ul>
        </div>
      </div>

      <!-- Bottom Bar -->
      <div class="pt-6 border-t border-[#3A3131] flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-[#9C8D89]">
        <div>
          © {{ new Date().getFullYear() }} SafeCell Skin Science Labs. All rights reserved.
        </div>
        <div class="flex items-center gap-4">
          <span>100% Secure Checkout</span>
          <span class="text-[#6B5E5E]">•</span>
          <span>Cash on Delivery</span>
          <span class="text-[#6B5E5E]">•</span>
          <span>Razorpay Verified</span>
        </div>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { ref } from 'vue';
import websiteService from '@/services/websiteService';
import { useToastStore } from '@/stores/toastStore';

const toast = useToastStore();
const emailInput = ref('');
const loading = ref(false);
const successMsg = ref('');

const handleNewsletter = async () => {
  if (!emailInput.value) return;
  loading.value = true;
  successMsg.value = '';
  try {
    const res = await websiteService.subscribeNewsletter(emailInput.value);
    if (res.success) {
      successMsg.value = res.message;
      toast.success(res.message);
      emailInput.value = '';
    }
  } catch (err) {
    toast.error('Failed to subscribe. Please try again.');
  } finally {
    loading.value = false;
  }
};
</script>
