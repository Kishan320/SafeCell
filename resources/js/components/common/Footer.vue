<template>
  <footer class="bg-[#292929] text-[#FAF7F2] pt-16 pb-12 border-t border-stone-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Top Newsletter Callout -->
      <div class="pb-12 mb-12 border-b border-stone-800 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        <div>
          <span class="text-xs uppercase tracking-[0.2em] text-[#EBC8C5] font-semibold">Join The SafeCell Ritual</span>
          <h3 class="font-serif text-2xl sm:text-3xl font-medium mt-1 text-white">
            Receive 10% off your first skincare order
          </h3>
          <p class="text-stone-400 text-sm mt-2 max-w-lg">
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
              class="flex-1 bg-stone-900 border border-stone-700 rounded-full px-5 py-3 text-sm text-white placeholder-stone-400 focus:outline-none focus:border-[#EBC8C5] transition"
            />
            <button
              type="submit"
              :disabled="loading"
              class="px-8 py-3 rounded-full bg-[#EBC8C5] text-[#292929] font-semibold text-sm hover:bg-[#F3D8C8] transition disabled:opacity-50 whitespace-nowrap"
            >
              {{ loading ? 'Subscribing...' : 'Subscribe' }}
            </button>
          </form>
          <p v-if="successMsg" class="text-emerald-400 text-xs mt-2">{{ successMsg }}</p>
        </div>
      </div>

      <!-- Links Grid -->
      <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-8 pb-12">
        <!-- Brand Info -->
        <div class="col-span-2">
          <div class="flex items-center space-x-3">
            <span class="w-8 h-8 rounded-full bg-[#EBC8C5] flex items-center justify-center text-[#292929] font-serif font-bold text-base">
              S
            </span>
            <span class="font-serif text-2xl font-semibold tracking-wider text-white">
              SAFE<span class="text-[#A7B5A0]">CELL</span>
            </span>
          </div>
          <p class="text-stone-400 text-xs sm:text-sm mt-4 leading-relaxed max-w-sm">
            SafeCell pioneers cellular barrier restoration with dermatologically proven, biomimetic skincare essentials designed for confidence and everyday radiance.
          </p>
          <div class="mt-6 flex space-x-3 text-xs text-stone-400">
            <span class="px-2.5 py-1 rounded-full bg-stone-800 border border-stone-700">Cruelty-Free</span>
            <span class="px-2.5 py-1 rounded-full bg-stone-800 border border-stone-700">Derm Tested</span>
            <span class="px-2.5 py-1 rounded-full bg-stone-800 border border-stone-700">Clean Actives</span>
          </div>
        </div>

        <!-- Shop by Category -->
        <div>
          <h4 class="text-xs uppercase tracking-widest font-semibold text-white mb-4">Shop Formulas</h4>
          <ul class="space-y-2.5 text-xs sm:text-sm text-stone-400">
            <li><router-link to="/shop?category=face-serum" class="hover:text-white transition">Cellular Serums</router-link></li>
            <li><router-link to="/shop?category=moisturizer" class="hover:text-white transition">Moisture Creams</router-link></li>
            <li><router-link to="/shop?category=sunscreen" class="hover:text-white transition">Invisible SPF 50+</router-link></li>
            <li><router-link to="/shop?category=face-wash" class="hover:text-white transition">Cleansers</router-link></li>
            <li><router-link to="/shop?category=body-lotion" class="hover:text-white transition">Body Lotions</router-link></li>
            <li><router-link to="/shop?category=lip-balm" class="hover:text-white transition">Lip Treatments</router-link></li>
          </ul>
        </div>

        <!-- About SafeCell -->
        <div>
          <h4 class="text-xs uppercase tracking-widest font-semibold text-white mb-4">The Science</h4>
          <ul class="space-y-2.5 text-xs sm:text-sm text-stone-400">
            <li><router-link to="/about" class="hover:text-white transition">About SafeCell</router-link></li>
            <li><router-link to="/about" class="hover:text-white transition">Our Clinical Philosophy</router-link></li>
            <li><router-link to="/contact" class="hover:text-white transition">Skincare Concierge</router-link></li>
            <li><router-link to="/shop" class="hover:text-white transition">All Products</router-link></li>
            <li><router-link to="/login" class="hover:text-white transition">Member Portal</router-link></li>
          </ul>
        </div>

        <!-- Customer Care & Policies -->
        <div>
          <h4 class="text-xs uppercase tracking-widest font-semibold text-white mb-4">Care & Legal</h4>
          <ul class="space-y-2.5 text-xs sm:text-sm text-stone-400">
            <li><router-link to="/contact" class="hover:text-white transition">Contact Us</router-link></li>
            <li><router-link to="/policies/shipping" class="hover:text-white transition">Shipping Policy</router-link></li>
            <li><router-link to="/policies/refund" class="hover:text-white transition">Return & Refunds</router-link></li>
            <li><router-link to="/policies/privacy" class="hover:text-white transition">Privacy Policy</router-link></li>
            <li><router-link to="/policies/terms" class="hover:text-white transition">Terms of Service</router-link></li>
          </ul>
        </div>
      </div>

      <!-- Bottom Bar -->
      <div class="pt-8 border-t border-stone-800 flex flex-col sm:flex-row justify-between items-center text-xs text-stone-400 gap-4">
        <div>
          © {{ new Date().getFullYear() }} SafeCell Skin Science Labs. All rights reserved.
        </div>
        <div class="flex items-center space-x-4">
          <span>100% Secure Checkout</span>
          <span>•</span>
          <span>Cash on Delivery</span>
          <span>•</span>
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
