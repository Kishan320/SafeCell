<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
      <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-stone-900">
        Your Shopping Bag
      </h1>
      <p class="text-xs sm:text-sm text-stone-500 mt-1">
        Review your cellular skincare rituals before proceeding to secure checkout.
      </p>
    </div>

    <!-- Empty State -->
    <div v-if="cartStore.items.length === 0" class="text-center py-20 bg-white rounded-3xl border border-stone-200 p-8 shadow-xs">
      <div class="w-20 h-20 rounded-full bg-stone-100 flex items-center justify-center mx-auto text-stone-400 text-3xl mb-4">
        🛍
      </div>
      <h2 class="font-serif text-xl font-bold text-stone-900">Your bag is currently empty</h2>
      <p class="text-xs text-stone-500 mt-2 max-w-sm mx-auto">
        Discover our high-potency serums, barrier creams, and invisible SPF 50+ formulations.
      </p>
      <router-link
        to="/shop"
        class="mt-6 inline-block px-8 py-3.5 rounded-full bg-stone-900 text-white font-semibold text-xs uppercase tracking-wider hover:bg-black transition shadow-md"
      >
        Explore SafeCell Skincare →
      </router-link>
    </div>

    <!-- Active Cart Layout -->
    <div v-else class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      
      <!-- Items List (8 cols) -->
      <div class="lg:col-span-8 space-y-6">
        
        <!-- Free Shipping Bar -->
        <div class="bg-[#F2EAE0] p-4 rounded-2xl border border-stone-200">
          <div class="flex justify-between items-center text-xs font-semibold text-stone-800 mb-1.5">
            <span v-if="cartStore.freeShippingRemaining <= 0" class="text-emerald-700 font-bold">
              🎉 You unlocked Free Express Shipping!
            </span>
            <span v-else>
              Add <span class="font-bold text-stone-900">₹{{ cartStore.freeShippingRemaining.toFixed(2) }}</span> more for Free Delivery
            </span>
            <span>Target: ₹{{ cartStore.freeShippingMin }}</span>
          </div>
          <div class="w-full bg-stone-300 h-2 rounded-full overflow-hidden">
            <div
              class="bg-[#A7B5A0] h-full rounded-full transition-all duration-500"
              :style="{ width: Math.min(100, (cartStore.subtotal / cartStore.freeShippingMin) * 100) + '%' }"
            ></div>
          </div>
        </div>

        <!-- Table of Items -->
        <div class="bg-white rounded-3xl p-6 border border-stone-200 shadow-xs divide-y divide-stone-100">
          <div
            v-for="item in cartStore.items"
            :key="item.id"
            class="py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row items-center justify-between gap-4"
          >
            <!-- Thumbnail & Title -->
            <div class="flex items-center space-x-4 w-full sm:w-auto">
              <div class="w-20 h-20 rounded-2xl bg-[#FAF7F2] p-2 flex items-center justify-center border border-stone-100 flex-shrink-0">
                <img :src="item.image" :alt="item.name" class="max-h-full max-w-full object-contain" />
              </div>
              <div class="min-w-0">
                <router-link :to="`/product/${item.slug}`" class="block font-serif text-sm sm:text-base font-semibold text-stone-900 hover:underline truncate">
                  {{ item.name }}
                </router-link>
                <p class="text-xs text-stone-400 mt-0.5">
                  Size: {{ item.variant_name || item.unit || 'Standard' }}
                </p>
                <p class="text-xs font-bold text-stone-900 mt-1">
                  {{ item.formatted_price }} each
                </p>
              </div>
            </div>

            <!-- Quantity & Subtotal Controls -->
            <div class="flex items-center justify-between sm:justify-end space-x-6 w-full sm:w-auto">
              <!-- Qty Stepper -->
              <div class="flex items-center border border-stone-200 rounded-lg overflow-hidden bg-stone-50">
                <button
                  @click="cartStore.updateQuantity(item.id, item.quantity - 1)"
                  class="px-3 py-1 text-xs text-stone-600 hover:bg-stone-200 transition"
                >
                  -
                </button>
                <span class="px-3 text-xs font-bold text-stone-900">{{ item.quantity }}</span>
                <button
                  @click="cartStore.updateQuantity(item.id, item.quantity + 1)"
                  class="px-3 py-1 text-xs text-stone-600 hover:bg-stone-200 transition"
                >
                  +
                </button>
              </div>

              <!-- Subtotal -->
              <span class="text-sm font-bold text-stone-900 min-w-[70px] text-right">
                {{ item.formatted_subtotal }}
              </span>

              <!-- Remove button -->
              <button
                @click="cartStore.removeItem(item.id)"
                class="text-stone-400 hover:text-rose-500 transition text-sm p-1"
                title="Remove Item"
              >
                ✕
              </button>
            </div>
          </div>
        </div>

        <!-- Bag Options -->
        <div class="flex justify-between items-center text-xs">
          <router-link to="/shop" class="text-stone-600 hover:text-stone-900 font-semibold underline">
            ← Continue Shopping
          </router-link>
          <button
            @click="cartStore.clearCart"
            class="text-rose-600 hover:text-rose-800 font-semibold underline"
          >
            Clear Entire Bag
          </button>
        </div>
      </div>

      <!-- Order Summary Card (4 cols) -->
      <div class="lg:col-span-4 bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-sm space-y-6">
        <h3 class="font-serif text-lg font-bold text-stone-900 border-b border-stone-100 pb-3">
          Order Summary
        </h3>

        <!-- Coupon Code Form -->
        <div class="space-y-2">
          <label class="text-xs font-bold text-stone-700 uppercase tracking-wider">Promo Code</label>
          <div class="flex space-x-2">
            <input
              v-model="couponCode"
              placeholder="e.g. SAFECELL10"
              class="flex-1 text-xs uppercase px-3 py-2 bg-[#FAF7F2] border border-stone-300 rounded-xl outline-none focus:border-stone-900"
            />
            <button
              @click="applyCoupon"
              :disabled="validatingCoupon || !couponCode"
              class="px-4 py-2 bg-stone-900 text-white rounded-xl text-xs font-semibold hover:bg-black transition disabled:opacity-50"
            >
              {{ validatingCoupon ? '...' : 'Apply' }}
            </button>
          </div>
          <p v-if="couponMessage" class="text-xs" :class="appliedDiscount > 0 ? 'text-emerald-600' : 'text-rose-500'">
            {{ couponMessage }}
          </p>
        </div>

        <!-- Breakdown -->
        <div class="space-y-3 text-xs pt-2">
          <div class="flex justify-between text-stone-600">
            <span>Bag Subtotal</span>
            <span class="font-bold text-stone-900">{{ cartStore.formattedSubtotal }}</span>
          </div>

          <div v-if="appliedDiscount > 0" class="flex justify-between text-emerald-600 font-semibold">
            <span>Promo Discount</span>
            <span>- ₹{{ appliedDiscount.toFixed(2) }}</span>
          </div>

          <div class="flex justify-between text-stone-600">
            <span>Estimated Express Shipping</span>
            <span class="font-bold text-stone-900">{{ finalShippingFee == 0 ? 'Free' : ('₹' + finalShippingFee.toFixed(2)) }}</span>
          </div>

          <div class="flex justify-between text-stone-600">
            <span>Estimated Taxes</span>
            <span class="font-bold text-stone-900">Included (₹0.00)</span>
          </div>

          <div class="flex justify-between text-base font-bold text-stone-900 pt-3 border-t border-stone-200">
            <span>Final Total</span>
            <span class="text-xl">₹{{ finalTotal.toFixed(2) }}</span>
          </div>
        </div>

        <router-link
          :to="{ path: '/checkout', query: appliedCouponCode ? { coupon: appliedCouponCode } : {} }"
          class="w-full block text-center py-4 rounded-full bg-stone-900 text-white font-bold text-sm hover:bg-black transition shadow-lg hover:scale-[1.02]"
        >
          Proceed to Checkout →
        </router-link>

        <div class="text-[11px] text-stone-600 space-y-1 text-center">
          <p>🔒 256-bit SSL Encrypted Checkout</p>
          <p>Cash on Delivery & Razorpay Accepted</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useCartStore } from '@/stores/cartStore';
import orderService from '@/services/orderService';
import { useToastStore } from '@/stores/toastStore';

const cartStore = useCartStore();
const toast = useToastStore();

const couponCode = ref('');
const validatingCoupon = ref(false);
const couponMessage = ref('');
const appliedDiscount = ref(0);
const appliedCouponCode = ref('');

const finalShippingFee = computed(() => {
  const currentSub = cartStore.subtotal - appliedDiscount.value;
  return (currentSub >= cartStore.freeShippingMin || currentSub <= 0) ? 0 : 50;
});

const finalTotal = computed(() => {
  const sub = Math.max(0, cartStore.subtotal - appliedDiscount.value);
  return sub + finalShippingFee.value;
});

const applyCoupon = async () => {
  if (!couponCode.value.trim()) return;
  validatingCoupon.value = true;
  couponMessage.value = '';
  try {
    const res = await orderService.validateCoupon(couponCode.value.trim(), cartStore.subtotal);
    if (res.success && res.data) {
      appliedDiscount.value = parseFloat(res.data.discount_amount) || 0;
      appliedCouponCode.value = res.data.code;
      couponMessage.value = `Applied coupon ${res.data.code}! Saved ₹${appliedDiscount.value.toFixed(2)}`;
      toast.success(couponMessage.value);
    }
  } catch (err) {
    appliedDiscount.value = 0;
    appliedCouponCode.value = '';
    couponMessage.value = err.response?.data?.message || 'Invalid coupon code.';
    toast.error(couponMessage.value);
  } finally {
    validatingCoupon.value = false;
  }
};
</script>
