<template>
  <footer class="bg-foreground text-background pt-16 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Top Newsletter Callout -->
      <div class="pb-12 mb-12 border-b border-white/10 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        <div>
          <span class="text-xs uppercase tracking-[0.2em] text-primary-foreground/70 font-semibold">Join The SafeCell Ritual</span>
          <h3 class="text-2xl sm:text-3xl font-bold mt-1 text-white">
            Receive 10% off your first skincare order
          </h3>
          <p class="text-white/60 text-sm mt-2 max-w-lg">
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
              class="flex-1 bg-white/5 border border-white/15 rounded-lg px-5 py-3 text-sm text-white placeholder:text-white/40 focus:outline-none focus:ring-2 focus:ring-primary/40 transition"
            />
            <button
              type="submit"
              :disabled="loading"
              class="px-8 py-3 rounded-lg bg-primary text-primary-foreground font-semibold text-sm hover:bg-primary/90 transition disabled:opacity-50 whitespace-nowrap"
            >
              {{ loading ? 'Subscribing...' : 'Subscribe' }}
            </button>
          </form>
          <p v-if="successMsg" class="text-positive text-xs mt-2">{{ successMsg }}</p>
        </div>
      </div>

      <!-- Links Grid -->
      <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-8 pb-12">
        <!-- Brand Info -->
        <div class="col-span-2">
          <div class="flex items-center space-x-2.5">
            <span class="w-8 h-8 gradient-primary rounded-lg flex items-center justify-center text-primary-foreground font-bold text-base">
              S
            </span>
            <span class="text-xl font-extrabold tracking-tight text-white">
              SAFE<span class="text-primary-foreground/80">CELL</span>
            </span>
          </div>
          <p class="text-white/60 text-xs sm:text-sm mt-4 leading-relaxed max-w-sm">
            SafeCell pioneers cellular barrier restoration with dermatologically proven, biomimetic skincare essentials designed for confidence and everyday radiance.
          </p>
          <div class="mt-6 flex space-x-3 text-xs text-white/60">
            <span class="px-2.5 py-1 rounded-full bg-white/5 border border-white/10">Cruelty-Free</span>
            <span class="px-2.5 py-1 rounded-full bg-white/5 border border-white/10">Derm Tested</span>
            <span class="px-2.5 py-1 rounded-full bg-white/5 border border-white/10">Clean Actives</span>
          </div>
        </div>

        <!-- Shop by Category -->
        <div>
          <h4 class="text-xs uppercase tracking-widest font-semibold text-white mb-4">Shop Formulas</h4>
          <ul class="space-y-2.5 text-xs sm:text-sm text-white/60">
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
          <ul class="space-y-2.5 text-xs sm:text-sm text-white/60">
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
          <ul class="space-y-2.5 text-xs sm:text-sm text-white/60">
            <li><router-link to="/contact" class="hover:text-white transition">Contact Us</router-link></li>
            <li><router-link to="/policies/shipping" class="hover:text-white transition">Shipping Policy</router-link></li>
            <li><router-link to="/policies/refund" class="hover:text-white transition">Return & Refunds</router-link></li>
            <li><router-link to="/policies/privacy" class="hover:text-white transition">Privacy Policy</router-link></li>
            <li><router-link to="/policies/terms" class="hover:text-white transition">Terms of Service</router-link></li>
          </ul>
        </div>
      </div>

      <!-- Bottom Bar -->
      <div class="pt-8 border-t border-white/10 flex flex-col sm:flex-row justify-between items-center text-xs text-white/50 gap-4">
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
