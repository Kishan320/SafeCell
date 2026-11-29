<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
      <h1 class="text-2xl sm:text-3xl font-bold text-foreground">
        Your Shopping Bag
      </h1>
      <p class="text-xs sm:text-sm text-muted-foreground mt-1">
        Review your cellular skincare rituals before proceeding to secure checkout.
      </p>
    </div>

    <!-- Empty State -->
    <div v-if="cartStore.items.length === 0" class="text-center py-20 bg-card rounded-xl border border-border p-8 shadow-xs">
      <div class="w-20 h-20 rounded-full bg-muted flex items-center justify-center mx-auto text-muted-foreground text-3xl mb-4">
        🛍
      </div>
      <h2 class="text-xl font-bold text-foreground">Your bag is currently empty</h2>
      <p class="text-xs text-muted-foreground mt-2 max-w-sm mx-auto">
        Discover our high-potency serums, barrier creams, and invisible SPF 50+ formulations.
      </p>
      <router-link
        to="/shop"
        class="mt-6 inline-block px-8 py-3.5 rounded-lg bg-primary text-primary-foreground font-semibold text-xs uppercase tracking-wider hover:bg-primary/90 transition shadow-md"
      >
        Explore SafeCell Skincare →
      </router-link>
    </div>

    <!-- Active Cart Layout -->
    <div v-else class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

      <!-- Items List (8 cols) -->
      <div class="lg:col-span-8 space-y-6">

        <!-- Free Shipping Bar -->
        <div class="bg-muted p-4 rounded-xl border border-border">
          <div class="flex justify-between items-center text-xs font-semibold text-foreground mb-1.5">
            <span v-if="cartStore.freeShippingRemaining <= 0" class="text-positive font-bold">
              🎉 You unlocked Free Express Shipping!
            </span>
            <span v-else>
              Add <span class="font-bold text-foreground">₹{{ cartStore.freeShippingRemaining.toFixed(2) }}</span> more for Free Delivery
            </span>
            <span>Target: ₹{{ cartStore.freeShippingMin }}</span>
          </div>
          <div class="w-full bg-border h-2 rounded-full overflow-hidden">
            <div
              class="bg-primary h-full rounded-full transition-all duration-500"
              :style="{ width: Math.min(100, (cartStore.subtotal / cartStore.freeShippingMin) * 100) + '%' }"
            ></div>
          </div>
        </div>

        <!-- Table of Items -->
        <div class="bg-card rounded-xl p-6 border border-border shadow-xs divide-y divide-border">
          <div
            v-for="item in cartStore.items"
            :key="item.id"
            class="py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row items-center justify-between gap-4"
          >
            <!-- Thumbnail & Title -->
            <div class="flex items-center space-x-4 w-full sm:w-auto">
              <div class="w-20 h-20 rounded-lg bg-muted p-2 flex items-center justify-center border border-border flex-shrink-0">
                <img :src="item.image" :alt="item.name" class="max-h-full max-w-full object-contain" />
              </div>
              <div class="min-w-0">
                <router-link :to="`/product/${item.slug}`" class="block text-sm sm:text-base font-semibold text-foreground hover:underline truncate">
                  {{ item.name }}
                </router-link>
                <p class="text-xs text-muted-foreground mt-0.5">
                  Size: {{ item.variant_name || item.unit || 'Standard' }}
                </p>
                <p class="text-xs font-bold text-foreground mt-1">
                  {{ item.formatted_price }} each
                </p>
              </div>
            </div>

            <!-- Quantity & Subtotal Controls -->
            <div class="flex items-center justify-between sm:justify-end space-x-6 w-full sm:w-auto">
              <!-- Qty Stepper -->
              <div class="flex items-center border border-border rounded-lg overflow-hidden bg-muted">
                <button
                  @click="cartStore.updateQuantity(item.id, item.quantity - 1)"
                  class="px-3 py-1 text-xs text-muted-foreground hover:bg-card transition"
                >
                  -
                </button>
                <span class="px-3 text-xs font-bold text-foreground">{{ item.quantity }}</span>
                <button
                  @click="cartStore.updateQuantity(item.id, item.quantity + 1)"
                  class="px-3 py-1 text-xs text-muted-foreground hover:bg-card transition"
                >
                  +
                </button>
              </div>

              <!-- Subtotal -->
              <span class="text-sm font-bold text-foreground min-w-[70px] text-right">
                {{ item.formatted_subtotal }}
              </span>

              <!-- Remove button -->
              <button
                @click="cartStore.removeItem(item.id)"
                class="text-muted-foreground hover:text-danger transition text-sm p-1"
                title="Remove Item"
              >
                ✕
              </button>
            </div>
          </div>
        </div>

        <!-- Bag Options -->
        <div class="flex justify-between items-center text-xs">
          <router-link to="/shop" class="text-muted-foreground hover:text-foreground font-semibold underline">
            ← Continue Shopping
          </router-link>
          <button
            @click="cartStore.clearCart"
            class="text-danger hover:text-danger/80 font-semibold underline"
          >
            Clear Entire Bag
          </button>
        </div>
      </div>

      <!-- Order Summary Card (4 cols) -->
      <div class="lg:col-span-4 bg-card p-6 sm:p-8 rounded-xl border border-border shadow-sm space-y-6">
        <h3 class="text-lg font-bold text-foreground border-b border-border pb-3">
          Order Summary
        </h3>

        <!-- Coupon Code Form -->
        <div class="space-y-2">
          <label class="text-xs font-bold text-foreground uppercase tracking-wider">Promo Code</label>
          <div class="flex space-x-2">
            <input
              v-model="couponCode"
              placeholder="e.g. SAFECELL10"
              class="flex-1 text-xs uppercase px-3 py-2 bg-card border border-border rounded-lg outline-none text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
            />
            <button
              @click="applyCoupon"
              :disabled="validatingCoupon || !couponCode"
              class="px-4 py-2 bg-primary text-primary-foreground rounded-lg text-xs font-semibold hover:bg-primary/90 transition disabled:opacity-50"
            >
              {{ validatingCoupon ? '...' : 'Apply' }}
            </button>
          </div>
          <p v-if="couponMessage" class="text-xs" :class="appliedDiscount > 0 ? 'text-positive' : 'text-danger'">
            {{ couponMessage }}
          </p>
        </div>

        <!-- Breakdown -->
        <div class="space-y-3 text-xs pt-2">
          <div class="flex justify-between text-muted-foreground">
            <span>Bag Subtotal</span>
            <span class="font-bold text-foreground">{{ cartStore.formattedSubtotal }}</span>
          </div>

          <div v-if="appliedDiscount > 0" class="flex justify-between text-positive font-semibold">
            <span>Promo Discount</span>
            <span>- ₹{{ appliedDiscount.toFixed(2) }}</span>
          </div>

          <div class="flex justify-between text-muted-foreground">
            <span>Estimated Express Shipping</span>
            <span class="font-bold text-foreground">{{ finalShippingFee == 0 ? 'Free' : ('₹' + finalShippingFee.toFixed(2)) }}</span>
          </div>

          <div class="flex justify-between text-muted-foreground">
            <span>Estimated Taxes</span>
            <span class="font-bold text-foreground">Included (₹0.00)</span>
          </div>

          <div class="flex justify-between text-base font-bold text-foreground pt-3 border-t border-border">
            <span>Final Total</span>
            <span class="text-xl">₹{{ finalTotal.toFixed(2) }}</span>
          </div>
        </div>

        <router-link
          :to="{ path: '/checkout', query: appliedCouponCode ? { coupon: appliedCouponCode } : {} }"
          class="w-full block text-center py-4 rounded-lg bg-primary text-primary-foreground font-bold text-sm hover:bg-primary/90 transition shadow-lg hover:scale-[1.02]"
        >
          Proceed to Checkout →
        </router-link>

        <div class="text-[11px] text-muted-foreground space-y-1 text-center">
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
