<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    <!-- Page Header -->
    <div class="pb-6 mb-8 border-b border-[#F0E4E2] flex flex-col sm:flex-row sm:items-end justify-between gap-4">
      <div>
        <p class="text-[11px] font-medium tracking-[0.14em] uppercase text-[#AD626D]">Shopping Bag</p>
        <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] mt-1">
          Your Shopping Bag
        </h1>
        <p class="text-sm text-[#726161] mt-1">
          Review your cellular skincare rituals before proceeding to secure checkout.
        </p>
      </div>
      <span v-if="cartStore.items.length > 0" class="text-xs text-[#726161] tabular-nums">
        {{ cartStore.itemsCount }} item(s)
      </span>
    </div>

    <!-- Empty State -->
    <div
      v-if="cartStore.items.length === 0"
      class="rounded-xl border border-dashed border-[#E6D6D3] bg-white py-14 px-6 text-center"
    >
      <div class="w-12 h-12 rounded-full bg-[#F9F2F0] text-[#C77D87] flex items-center justify-center mx-auto mb-4">
        <ShoppingBag class="w-6 h-6" />
      </div>
      <h2 class="font-serif text-2xl font-semibold text-[#292323]">Your bag is currently empty</h2>
      <p class="text-sm text-[#726161] mt-2 max-w-sm mx-auto">
        Discover our high-potency serums, barrier creams, and invisible SPF 50+ formulations.
      </p>
      <router-link
        to="/shop"
        class="mt-6 inline-block px-5 py-2.5 rounded-lg text-sm font-medium bg-[#292323] text-white hover:bg-[#3F3636] transition-colors"
      >
        Explore SafeCell Skincare →
      </router-link>
    </div>

    <!-- Active Cart Layout -->
    <div v-else class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

      <!-- Items List (8 cols) -->
      <div class="lg:col-span-8 space-y-6">

        <!-- Free Shipping Bar -->
        <div class="bg-[#FDF5F3] p-4 rounded-xl border border-[#F0E4E2]">
          <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-1.5 text-xs font-medium text-[#3F3636] mb-2">
            <span v-if="cartStore.freeShippingRemaining <= 0" class="font-semibold text-[#26966F]">
              🎉 You unlocked Free Express Shipping!
            </span>
            <span v-else>
              Add <span class="font-semibold text-[#292323] tabular-nums">₹{{ cartStore.freeShippingRemaining.toFixed(2) }}</span> more for Free Delivery
            </span>
            <span class="text-[#726161] tabular-nums">Target: ₹{{ cartStore.freeShippingMin }}</span>
          </div>
          <div class="w-full bg-[#EBD7D4] h-2 rounded-full overflow-hidden">
            <div
              class="bg-[#C77D87] h-full rounded-full transition-all duration-500"
              :style="{ width: Math.min(100, (cartStore.subtotal / cartStore.freeShippingMin) * 100) + '%' }"
            ></div>
          </div>
        </div>

        <!-- Table of Items -->
        <div class="bg-white rounded-xl border border-[#F0E4E2] px-5">
          <div
            v-for="item in cartStore.items"
            :key="item.id"
            class="py-5 first:pt-4 last:pb-4 flex flex-col sm:flex-row items-center justify-between gap-4 border-b border-[#F6ECEA] last:border-b-0"
          >
            <!-- Thumbnail & Title -->
            <div class="flex items-center gap-4 w-full sm:w-auto">
              <div class="w-20 h-20 rounded-lg bg-[#F9F2F0] p-2 flex items-center justify-center border border-[#F0E4E2] flex-shrink-0 overflow-hidden">
                <img :src="item.image" :alt="item.name" class="max-h-full max-w-full object-contain" />
              </div>
              <div class="min-w-0">
                <router-link
                  :to="`/product/${item.slug}`"
                  class="block font-serif text-lg sm:text-xl font-semibold text-[#292323] hover:text-[#B26772] transition-colors truncate"
                >
                  {{ item.name }}
                </router-link>
                <p class="text-[11px] text-[#726161] mt-0.5">
                  Size: {{ item.variant_name || item.unit || 'Standard' }}
                </p>
                <p class="text-xs font-medium text-[#3F3636] tabular-nums mt-1">
                  {{ item.formatted_price }} each
                </p>
              </div>
            </div>

            <!-- Quantity & Subtotal Controls -->
            <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto">
              <!-- Qty Stepper -->
              <div class="inline-flex items-center rounded-lg border border-[#E6D6D3] bg-white overflow-hidden">
                <button
                  @click="cartStore.updateQuantity(item.id, item.quantity - 1)"
                  aria-label="Decrease quantity"
                  class="w-8 h-8 flex items-center justify-center text-sm text-[#292323] hover:bg-[#F9F2F0] transition-colors cursor-pointer"
                >
                  −
                </button>
                <span class="w-9 text-center text-sm font-medium text-[#292323] tabular-nums">{{ item.quantity }}</span>
                <button
                  @click="cartStore.updateQuantity(item.id, item.quantity + 1)"
                  aria-label="Increase quantity"
                  class="w-8 h-8 flex items-center justify-center text-sm text-[#292323] hover:bg-[#F9F2F0] transition-colors cursor-pointer"
                >
                  +
                </button>
              </div>

              <!-- Subtotal -->
              <span class="text-sm font-semibold text-[#292323] tabular-nums min-w-[70px] text-right">
                {{ item.formatted_subtotal }}
              </span>

              <!-- Remove button -->
              <button
                @click="cartStore.removeItem(item.id)"
                class="p-1.5 rounded-lg text-[#9A8989] hover:text-[#DC5656] hover:bg-[#FDEFEF] transition-colors cursor-pointer"
                title="Remove Item"
                aria-label="Remove item"
              >
                <X class="w-4 h-4" />
              </button>
            </div>
          </div>
        </div>

        <!-- Bag Options -->
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2 text-xs">
          <router-link to="/shop" class="text-sm font-medium text-[#AD626D] hover:underline self-start">
            ← Continue Shopping
          </router-link>
          <button
            @click="cartStore.clearCart"
            class="font-medium text-[#DC5656] hover:bg-[#FCEEEE] px-2.5 py-1.5 rounded-lg transition-colors cursor-pointer self-end sm:self-auto"
          >
            Clear Entire Bag
          </button>
        </div>
      </div>

      <!-- Order Summary Card (4 cols) -->
      <div class="lg:col-span-4 bg-white p-6 sm:p-8 rounded-xl border border-[#F0E4E2] space-y-6">
        <h3 class="font-serif text-xl font-semibold text-[#292323] pb-3 border-b border-[#F0E4E2]">
          Order Summary
        </h3>

        <!-- Coupon Code Form -->
        <div class="space-y-2">
          <label class="flex items-center gap-2 text-xs font-semibold text-[#292323]">
            <Tag class="w-4 h-4 text-[#C77D87]" />
            Promo Code
          </label>
          <div class="flex gap-2">
            <input
              v-model="couponCode"
              placeholder="e.g. SAFECELL10"
              class="flex-1 rounded-lg border border-[#E4D3CF] bg-white px-3 py-2 text-xs uppercase text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
            />
            <button
              @click="applyCoupon"
              :disabled="validatingCoupon || !couponCode"
              class="px-4 py-2 rounded-lg text-xs font-medium bg-[#F5E8E6] text-[#292323] hover:bg-[#EBD7D4] transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ validatingCoupon ? '...' : 'Apply' }}
            </button>
          </div>
          <p v-if="couponMessage" class="text-xs" :class="appliedDiscount > 0 ? 'text-[#26966F]' : 'text-[#DC5656]'">
            {{ couponMessage }}
          </p>
        </div>

        <!-- Breakdown -->
        <div class="space-y-2.5 text-sm pt-2">
          <div class="flex justify-between text-[#5C4E4E]">
            <span>Bag Subtotal</span>
            <span class="font-medium text-[#292323] tabular-nums">{{ cartStore.formattedSubtotal }}</span>
          </div>

          <div v-if="appliedDiscount > 0" class="flex justify-between text-[#26966F]">
            <span>Promo Discount</span>
            <span class="font-medium tabular-nums">− ₹{{ appliedDiscount.toFixed(2) }}</span>
          </div>

          <div class="flex justify-between text-[#5C4E4E]">
            <span>Estimated Express Shipping</span>
            <span class="font-medium text-[#292323] tabular-nums">{{ finalShippingFee == 0 ? 'Complimentary' : ('₹' + finalShippingFee.toFixed(2)) }}</span>
          </div>

          <div class="flex justify-between text-[#5C4E4E]">
            <span>Estimated Taxes</span>
            <span class="font-medium text-[#292323] tabular-nums">Included (₹0.00)</span>
          </div>

          <div class="flex justify-between pt-3 border-t border-[#F0E4E2]">
            <span class="text-sm font-semibold text-[#292323]">Final Total</span>
            <span class="text-xl font-semibold text-[#292323] tabular-nums">₹{{ finalTotal.toFixed(2) }}</span>
          </div>
        </div>

        <router-link
          :to="{ path: '/checkout', query: appliedCouponCode ? { coupon: appliedCouponCode } : {} }"
          class="w-full block text-center px-5 py-3.5 rounded-lg text-sm font-medium bg-[#292323] text-white hover:bg-[#3F3636] transition-colors"
        >
          Proceed to Checkout →
        </router-link>

        <div class="text-[11px] text-[#726161] space-y-1 text-center pt-2 border-t border-[#F6ECEA]">
          <p class="flex items-center justify-center gap-1.5">
            <ShieldCheck class="w-3.5 h-3.5 text-[#C77D87]" />
            256-bit SSL Encrypted Checkout
          </p>
          <p>Cash on Delivery & Razorpay Accepted</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { ShoppingBag, ShieldCheck, Tag, X } from 'lucide-vue-next';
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
