<template>
  <footer class="bg-[#231D1B] text-[#F2EAE3] border-t border-[#C29D57]/30 pt-16 pb-24 sm:pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Newsletter -->
      <div class="pb-14 mb-12 border-b border-white/10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-6 space-y-2.5">
          <p class="text-[11px] uppercase tracking-[0.26em] text-[#DFC690] font-medium">The SafeCell Private List</p>
          <h3 class="font-serif text-3xl sm:text-4xl font-medium text-white leading-tight">
            Unlock 10% off your first ritual
          </h3>
          <p class="text-[#C7BBB3] text-sm leading-relaxed max-w-lg">
            Receive skincare notes, hydration guides, and exclusive offers on SafeCell Advanced Daily Moisturising Body Lotion.
          </p>
        </div>
        <div class="lg:col-span-6">
          <form @submit.prevent="handleNewsletter" class="flex flex-col sm:flex-row gap-3">
            <input
              v-model="emailInput"
              type="email"
              required
              placeholder="Your email address"
              aria-label="Email address"
              class="flex-1 bg-white/5 border border-white/18 rounded-full px-6 py-3.5 text-sm text-white placeholder-[#A59890] focus:outline-none focus:border-[#C29D57] focus:ring-2 focus:ring-[#C29D57]/25 transition"
            />
            <button
              type="submit"
              :disabled="loading"
              class="px-8 py-3.5 rounded-full bg-[#C29D57] text-[#231D1B] font-semibold text-xs uppercase tracking-[0.14em] hover:bg-[#DFC690] transition-colors disabled:opacity-50 whitespace-nowrap cursor-pointer"
            >
              {{ loading ? 'Joining...' : 'Join List' }}
            </button>
          </form>
          <p v-if="successMsg" class="text-[#B8E6D3] text-xs mt-2.5 px-2">{{ successMsg }}</p>
        </div>
      </div>

      <!-- Links Grid -->
      <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-10 pb-12">
        <div class="col-span-2 space-y-4">
          <router-link to="/" class="inline-block">
            <span class="font-serif text-3xl font-semibold tracking-[0.22em] text-white">SAFECELL</span>
            <span class="block text-[10px] tracking-[0.26em] uppercase text-[#C29D57] mt-1">
              Rejuvenation • Protection • Purity
            </span>
          </router-link>
          <p class="text-[#C7BBB3] text-xs sm:text-sm leading-relaxed max-w-sm">
            Elevated daily body care formulated with 2% Niacinamide, Avocado Oil, Pro-Vitamin B5, Glycerin &amp; Vitamin E for effortless 48-hour hydration.
          </p>
          <div class="flex flex-wrap gap-2 text-[10px] uppercase tracking-[0.12em] text-[#DFC690]">
            <span class="px-3 py-1 rounded-full border border-[#C29D57]/35 bg-white/[0.03]">Paraben Free</span>
            <span class="px-3 py-1 rounded-full border border-[#C29D57]/35 bg-white/[0.03]">Cruelty Free</span>
            <span class="px-3 py-1 rounded-full border border-[#C29D57]/35 bg-white/[0.03]">In Vivo Tested</span>
          </div>
        </div>

        <div>
          <h4 class="font-serif text-xl font-medium text-white mb-4">Shop Packs</h4>
          <ul class="space-y-2.5 text-xs sm:text-sm text-[#C7BBB3]">
            <li><router-link to="/product/safecell-body-lotion-pack-of-1" class="hover:text-[#DFC690] transition-colors">1 Pack (300 ml) — ₹399</router-link></li>
            <li><router-link to="/product/safecell-body-lotion-pack-of-2" class="hover:text-[#DFC690] transition-colors">2 Packs (600 ml) — ₹612</router-link></li>
            <li><router-link to="/product/safecell-body-lotion-pack-of-3" class="hover:text-[#DFC690] transition-colors">3 Packs (900 ml) — ₹799</router-link></li>
            <li><router-link to="/shop" class="hover:text-[#DFC690] transition-colors">Compare All Packs</router-link></li>
          </ul>
        </div>

        <div>
          <h4 class="font-serif text-xl font-medium text-white mb-4">Explore</h4>
          <ul class="space-y-2.5 text-xs sm:text-sm text-[#C7BBB3]">
            <li><router-link to="/#benefits" class="hover:text-[#DFC690] transition-colors">Key Benefits</router-link></li>
            <li><router-link to="/#ingredients" class="hover:text-[#DFC690] transition-colors">5 Active Ingredients</router-link></li>
            <li><router-link to="/#texture" class="hover:text-[#DFC690] transition-colors">Texture &amp; Ritual</router-link></li>
            <li><router-link to="/#gallery" class="hover:text-[#DFC690] transition-colors">Product Gallery</router-link></li>
            <li><router-link to="/#reviews" class="hover:text-[#DFC690] transition-colors">Customer Reviews</router-link></li>
            <li><router-link to="/#faq" class="hover:text-[#DFC690] transition-colors">FAQs</router-link></li>
          </ul>
        </div>

        <div>
          <h4 class="font-serif text-xl font-medium text-white mb-4">Concierge</h4>
          <ul class="space-y-2.5 text-xs sm:text-sm text-[#C7BBB3]">
            <li><router-link to="/about" class="hover:text-[#DFC690] transition-colors">Our Story</router-link></li>
            <li><router-link to="/contact" class="hover:text-[#DFC690] transition-colors">Contact Us</router-link></li>
            <li><router-link to="/shipping-policy" class="hover:text-[#DFC690] transition-colors">Shipping Policy</router-link></li>
            <li><router-link to="/refund-policy" class="hover:text-[#DFC690] transition-colors">Returns &amp; Refunds</router-link></li>
            <li><router-link to="/privacy-policy" class="hover:text-[#DFC690] transition-colors">Privacy Policy</router-link></li>
            <li><router-link to="/terms-and-conditions" class="hover:text-[#DFC690] transition-colors">Terms</router-link></li>
          </ul>
        </div>
      </div>

      <!-- Bottom Bar -->
      <div class="pt-6 border-t border-white/10 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-[#A59890]">
        <div>© {{ new Date().getFullYear() }} SafeCell Skincare. All rights reserved.</div>
        <div class="flex flex-wrap justify-center items-center gap-4">
          <span>FREE Express Delivery</span>
          <span class="text-[#C29D57]/60">•</span>
          <span>Cash on Delivery</span>
          <span class="text-[#C29D57]/60">•</span>
          <span>Razorpay Secure Checkout</span>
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
  } catch {
    toast.error('Failed to subscribe. Please try again.');
  } finally {
    loading.value = false;
  }
};
</script>
