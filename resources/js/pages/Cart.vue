<template>
  <div class="bg-[#FFFCFA] min-h-screen">
    <!-- Luxury Header Band -->
    <section class="bg-gradient-to-br from-[#FBF2F4] via-white to-[#F6F0E9] border-b border-[#EFE6DD] py-10 lg:py-14">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-[#7C6E68] mb-3 font-medium" aria-label="Breadcrumb">
          <router-link to="/" class="hover:text-[#9E7B3B] transition-colors">Home</router-link>
          <span>/</span>
          <span class="text-[#26201E] font-semibold">Shopping Bag</span>
        </nav>
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
          <div class="space-y-1">
            <p class="text-[11px] font-semibold tracking-[0.24em] uppercase text-[#9E7B3B]">
              SafeCell Checkout
            </p>
            <h1 class="text-3xl sm:text-4xl font-semibold text-[#26201E] tracking-tight">
              Your Shopping Bag
            </h1>
            <p class="text-sm text-[#594D48]">
              Review your SafeCell Body Lotion packs before proceeding to secure checkout.
            </p>
          </div>
          <span
            v-if="cartStore.itemsCount > 0"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-[#E9DDD2] text-xs font-semibold text-[#26201E] tabular-nums shrink-0"
          >
            <ShoppingBag class="w-4 h-4 text-[#C29D57]" />
            {{ cartStore.itemsCount }} {{ cartStore.itemsCount === 1 ? 'Pack' : 'Packs' }} in Bag
          </span>
        </div>
      </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
      <!-- Empty State -->
      <div
        v-if="cartStore.items.length === 0"
        class="rounded-3xl border border-dashed border-[#E2D5C7] bg-white py-16 px-6 text-center max-w-2xl mx-auto shadow-[0_8px_28px_rgba(38,32,30,0.03)]"
      >
        <div class="w-16 h-16 rounded-full bg-[#FBF2F4] border border-[#EED3DA] text-[#8E5161] flex items-center justify-center mx-auto mb-5">
          <ShoppingBag class="w-7 h-7" stroke-width="1.6" />
        </div>
        <h2 class="text-2xl font-semibold text-[#26201E]">Your shopping bag is empty</h2>
        <p class="text-sm text-[#7C6E68] mt-2 max-w-md mx-auto leading-relaxed">
          Choose from our 1 Pack (₹399), 2 Packs (₹612 — Popular), or 3 Packs (₹799 — Best Value) of SafeCell Advanced Daily Moisturising Body Lotion (300 ml).
        </p>
        <div class="mt-8 flex flex-col sm:flex-row justify-center gap-3">
          <router-link
            to="/#choose-pack"
            class="px-7 py-3.5 rounded-full text-xs font-semibold uppercase tracking-[0.12em] bg-[#26201E] text-white hover:bg-[#9E7B3B] transition-colors"
          >
            Choose Your Pack →
          </router-link>
          <router-link
            to="/shop"
            class="px-7 py-3.5 rounded-full text-xs font-semibold uppercase tracking-[0.12em] bg-white border border-[#DECFC2] text-[#26201E] hover:border-[#C29D57] transition-colors"
          >
            Compare All 3 Packs
          </router-link>
        </div>
      </div>

      <!-- Active Cart Layout -->
      <div v-else class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Left: Bag Items (8 cols) -->
        <div class="lg:col-span-8 space-y-6">
          <!-- Free Delivery Confirmation Banner -->
          <div class="rounded-2xl bg-gradient-to-r from-[#FBF7EE] via-[#FFFCFA] to-[#FBF2F4] border border-[#E6D6B0] p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
              <span class="w-9 h-9 rounded-full bg-white border border-[#E6D6B0] text-[#9E7B3B] flex items-center justify-center shrink-0">
                <Truck class="w-4 h-4" />
              </span>
              <div>
                <p class="text-xs sm:text-sm font-semibold text-[#26201E]">
                  Free Express Delivery Unlocked!
                </p>
                <p class="text-[11px] text-[#7C6E68]">
                  Every SafeCell Body Lotion pack ships free across India with COD available.
                </p>
              </div>
            </div>
            <span class="px-3 py-1 rounded-full bg-[#EAF6F1] text-[#26966F] text-[10px] font-semibold uppercase tracking-wide">
              ₹0 Shipping
            </span>
          </div>

          <!-- Items Card -->
          <div class="bg-white rounded-3xl border border-[#E9DDD2] overflow-hidden shadow-[0_10px_30px_rgba(38,32,30,0.04)]">
            <div class="hidden sm:grid grid-cols-12 gap-4 px-6 py-3.5 bg-[#FBF8F5] border-b border-[#EFE6DD] text-[11px] font-semibold uppercase tracking-[0.12em] text-[#7C6E68]">
              <div class="col-span-6">Product</div>
              <div class="col-span-3 text-center">Quantity</div>
              <div class="col-span-3 text-right">Subtotal</div>
            </div>

            <div class="divide-y divide-[#EFE6DD]">
              <div
                v-for="item in cartStore.items"
                :key="item.id"
                class="p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-12 gap-5 items-center"
              >
                <!-- Thumbnail & Details -->
                <div class="sm:col-span-6 flex items-center gap-4 min-w-0">
                  <router-link
                    :to="`/product/${item.slug}`"
                    class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-[#FBF2F4] border border-[#E9DDD2] overflow-hidden shrink-0 block"
                  >
                    <img
                      :src="item.image"
                      :alt="item.name"
                      class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                    />
                  </router-link>

                  <div class="min-w-0 flex-1 space-y-1">
                    <router-link
                      :to="`/product/${item.slug}`"
                      class="block text-sm sm:text-[15px] font-semibold text-[#26201E] hover:text-[#9E7B3B] transition-colors line-clamp-2 leading-snug"
                    >
                      {{ item.name }}
                    </router-link>
                    <p class="text-[11px] text-[#7C6E68] font-medium">
                      {{ item.variant_name || item.unit || '300 ml' }}
                    </p>
                    <p class="text-xs font-semibold text-[#8E5161] tabular-nums">
                      {{ item.formatted_price }} each
                    </p>
                    <button
                      type="button"
                      @click="cartStore.removeItem(item.id)"
                      class="inline-flex items-center gap-1 text-[11px] font-medium text-[#8F7E76] hover:text-[#DC5656] transition-colors cursor-pointer pt-0.5 sm:hidden"
                    >
                      <Trash2 class="w-3.5 h-3.5" /> Remove
                    </button>
                  </div>
                </div>

                <!-- Quantity Stepper -->
                <div class="sm:col-span-3 flex items-center justify-between sm:justify-center gap-3">
                  <span class="text-xs font-medium text-[#7C6E68] sm:hidden">Quantity</span>
                  <div class="inline-flex items-center rounded-full border border-[#DECFC2] bg-[#FFFCFA] h-10">
                    <button
                      type="button"
                      @click="cartStore.updateQuantity(item.id, item.quantity - 1)"
                      aria-label="Decrease quantity"
                      class="w-9 h-full flex items-center justify-center text-[#594D48] hover:text-[#26201E] cursor-pointer"
                    >
                      <Minus class="w-3.5 h-3.5" />
                    </button>
                    <span class="w-8 text-center text-sm font-semibold text-[#26201E] tabular-nums">
                      {{ item.quantity }}
                    </span>
                    <button
                      type="button"
                      @click="cartStore.updateQuantity(item.id, item.quantity + 1)"
                      aria-label="Increase quantity"
                      class="w-9 h-full flex items-center justify-center text-[#594D48] hover:text-[#26201E] cursor-pointer"
                    >
                      <Plus class="w-3.5 h-3.5" />
                    </button>
                  </div>
                </div>

                <!-- Line Subtotal & Remove -->
                <div class="sm:col-span-3 flex items-center justify-between sm:justify-end gap-3">
                  <span class="text-xs font-medium text-[#7C6E68] sm:hidden">Subtotal</span>
                  <div class="flex items-center gap-3">
                    <span class="text-base font-semibold text-[#26201E] tabular-nums">
                      {{ item.formatted_subtotal }}
                    </span>
                    <button
                      type="button"
                      @click="cartStore.removeItem(item.id)"
                      title="Remove item"
                      aria-label="Remove item"
                      class="hidden sm:flex w-8 h-8 rounded-full items-center justify-center text-[#9D8E86] hover:text-[#DC5656] hover:bg-[#FCEEEE] transition-colors cursor-pointer"
                    >
                      <Trash2 class="w-4 h-4" />
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Footer Actions under Cart Table -->
          <div class="flex flex-wrap items-center justify-between gap-3 px-1">
            <router-link
              to="/#choose-pack"
              class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-medium text-[#8E5161] hover:text-[#26201E] transition-colors"
            >
              ← Continue Shopping
            </router-link>
            <button
              type="button"
              @click="handleClearBag"
              class="text-xs font-medium text-[#DC5656] hover:bg-[#FCEEEE] px-3.5 py-2 rounded-full transition-colors cursor-pointer"
            >
              Clear Entire Bag
            </button>
          </div>
        </div>

        <!-- Right: Sticky Order Summary (4 cols) -->
        <aside class="lg:col-span-4 lg:sticky lg:top-24 bg-white p-6 sm:p-7 rounded-3xl border border-[#E9DDD2] shadow-[0_14px_40px_rgba(38,32,30,0.05)] space-y-6">
          <div class="pb-4 border-b border-[#EFE6DD]">
            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#9E7B3B]">
              Order Summary
            </p>
            <h2 class="text-xl font-semibold text-[#26201E] mt-0.5">Price Details</h2>
          </div>

          <!-- Promo Code Section -->
          <div class="space-y-2.5">
            <div class="flex items-center justify-between gap-2">
              <label class="flex items-center gap-1.5 text-xs font-semibold text-[#26201E]">
                <Tag class="w-3.5 h-3.5 text-[#C29D57]" />
                Apply Coupon
              </label>
              <button
                v-if="!appliedCouponCode"
                type="button"
                @click="quickApplyCoupon('SAFECELL10')"
                class="text-[10px] font-mono font-semibold text-[#9E7B3B] bg-[#FBF7EE] border border-dashed border-[#C29D57] px-2.5 py-1 rounded-full hover:bg-[#C29D57] hover:text-white transition-colors cursor-pointer"
              >
                Use SAFECELL10
              </button>
            </div>

            <div class="flex gap-2">
              <input
                v-model="couponCode"
                @keyup.enter="applyCoupon"
                placeholder="Enter code (SAFECELL10)"
                aria-label="Coupon code"
                class="flex-1 min-w-0 rounded-full border border-[#DECFC2] bg-[#FFFCFA] px-4 py-2.5 text-xs uppercase text-[#26201E] placeholder-[#9D8E86] focus:border-[#C29D57] focus:ring-2 focus:ring-[#C29D57]/20 outline-none transition"
              />
              <button
                type="button"
                @click="applyCoupon"
                :disabled="validatingCoupon || !couponCode.trim()"
                class="px-5 py-2.5 rounded-full text-xs font-semibold bg-[#F6F0E9] text-[#26201E] hover:bg-[#26201E] hover:text-white transition-colors cursor-pointer disabled:opacity-50"
              >
                {{ validatingCoupon ? '...' : 'Apply' }}
              </button>
            </div>

            <div
              v-if="couponMessage"
              class="flex items-center justify-between gap-2 rounded-xl px-3 py-2 text-xs"
              :class="appliedDiscount > 0 ? 'bg-[#EAF6F1] text-[#26966F]' : 'bg-[#FCEEEE] text-[#DC5656]'"
            >
              <span>{{ couponMessage }}</span>
              <button
                v-if="appliedDiscount > 0"
                type="button"
                @click="removeCoupon"
                class="text-[11px] underline font-semibold shrink-0 cursor-pointer"
              >
                Remove
              </button>
            </div>
          </div>

          <!-- Breakdown -->
          <div class="space-y-3 text-sm pt-2 border-t border-[#EFE6DD]">
            <div class="flex justify-between text-[#594D48]">
              <span>Subtotal ({{ cartStore.itemsCount }} {{ cartStore.itemsCount === 1 ? 'pack' : 'packs' }})</span>
              <span class="font-medium text-[#26201E] tabular-nums">{{ cartStore.formattedSubtotal }}</span>
            </div>

            <div v-if="appliedDiscount > 0" class="flex justify-between text-[#26966F]">
              <span>Coupon ({{ appliedCouponCode }})</span>
              <span class="font-semibold tabular-nums">− ₹{{ appliedDiscount.toFixed(2) }}</span>
            </div>

            <div class="flex justify-between text-[#594D48]">
              <span>Express Delivery</span>
              <span class="font-semibold text-[#26966F]">FREE</span>
            </div>

            <div class="flex justify-between text-[#594D48]">
              <span>Taxes</span>
              <span class="font-medium text-[#7C6E68]">Included</span>
            </div>

            <div class="flex justify-between items-baseline pt-4 border-t border-[#EFE6DD]">
              <span class="text-sm font-semibold text-[#26201E]">Total Payable</span>
              <span class="text-2xl font-semibold text-[#26201E] tabular-nums">
                ₹{{ finalTotal.toFixed(2) }}
              </span>
            </div>
          </div>

          <router-link
            :to="{ path: '/checkout', query: appliedCouponCode ? { coupon: appliedCouponCode } : {} }"
            class="w-full flex items-center justify-center gap-2 py-4 rounded-full bg-[#26201E] text-white text-xs sm:text-[13px] font-semibold uppercase tracking-[0.12em] hover:bg-[#9E7B3B] transition-colors shadow-[0_12px_28px_rgba(38,32,30,0.16)]"
          >
            <span>Proceed to Checkout</span>
            <ArrowRight class="w-4 h-4" />
          </router-link>

          <!-- Trust Notes -->
          <div class="pt-4 border-t border-[#EFE6DD] space-y-2 text-[11px] text-[#7C6E68]">
            <p class="flex items-center gap-2">
              <ShieldCheck class="w-4 h-4 text-[#C29D57] shrink-0" />
              <span>100% Secure Razorpay &amp; SSL Checkout</span>
            </p>
            <p class="flex items-center gap-2">
              <Banknote class="w-4 h-4 text-[#C29D57] shrink-0" />
              <span>Cash on Delivery (COD) Available</span>
            </p>
            <p class="flex items-center gap-2">
              <BadgeCheck class="w-4 h-4 text-[#C29D57] shrink-0" />
              <span>Dermatologist Tested • Paraben &amp; Cruelty Free</span>
            </p>
          </div>
        </aside>
      </div>

      <!-- Quick Add / Upgrade Pack Strip -->
      <section class="mt-16 pt-12 border-t border-[#EFE6DD]">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-7">
          <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-[#9E7B3B]">
              Save More Per 100 ml
            </p>
            <h2 class="text-2xl font-semibold text-[#26201E] mt-0.5">
              Quick Add or Upgrade Pack
            </h2>
          </div>
          <router-link to="/shop" class="text-xs font-semibold text-[#8E5161] hover:underline">
            Compare all 3 packs →
          </router-link>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
          <div
            v-for="pack in quickPacks"
            :key="pack.id"
            class="bg-white rounded-2xl border border-[#E9DDD2] p-4 flex items-center gap-4 hover:border-[#C29D57] transition-all"
          >
            <router-link :to="`/product/${pack.slug}`" class="w-16 h-16 rounded-xl overflow-hidden bg-[#FBF2F4] border border-[#EFE6DD] shrink-0">
              <img :src="pack.thumbnail" :alt="pack.name" class="w-full h-full object-cover" />
            </router-link>
            <div class="min-w-0 flex-1">
              <p class="text-xs font-semibold text-[#26201E] truncate">{{ pack.unit }}</p>
              <div class="flex items-baseline gap-1.5 mt-0.5 tabular-nums">
                <span class="text-sm font-bold text-[#26201E]">₹{{ Number(pack.final_price).toLocaleString('en-IN') }}</span>
                <span class="text-[11px] text-[#9D8E86] line-through">₹{{ Number(pack.price).toLocaleString('en-IN') }}</span>
              </div>
              <p class="text-[10px] font-semibold text-[#26966F]">{{ pack.discount_percentage }}% OFF</p>
            </div>
            <button
              type="button"
              @click="quickAddPack(pack.id)"
              class="shrink-0 px-3.5 py-2 rounded-full bg-[#F8E6EA] text-[#26201E] text-[11px] font-semibold hover:bg-[#26201E] hover:text-white transition-colors cursor-pointer"
            >
              + Add
            </button>
          </div>
        </div>
      </section>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import {
  ArrowRight,
  BadgeCheck,
  Banknote,
  Minus,
  Plus,
  ShieldCheck,
  ShoppingBag,
  Tag,
  Trash2,
  Truck,
} from 'lucide-vue-next';
import { useCartStore } from '@/stores/cartStore';
import { useProductStore } from '@/stores/productStore';
import orderService from '@/services/orderService';
import { useToastStore } from '@/stores/toastStore';

const cartStore = useCartStore();
const productStore = useProductStore();
const toast = useToastStore();

const couponCode = ref('');
const validatingCoupon = ref(false);
const couponMessage = ref('');
const appliedDiscount = ref(0);
const appliedCouponCode = ref('');

const quickPacks = computed(() =>
  [...productStore.products]
    .sort((a, b) => Number(a.final_price || a.price) - Number(b.final_price || b.price))
    .slice(0, 3)
);

const finalTotal = computed(() => Math.max(0, cartStore.subtotal - appliedDiscount.value));

const applyCoupon = async () => {
  if (!couponCode.value.trim()) return;
  validatingCoupon.value = true;
  couponMessage.value = '';
  try {
    const res = await orderService.validateCoupon(couponCode.value.trim(), cartStore.subtotal);
    if (res.success && res.data) {
      appliedDiscount.value = parseFloat(res.data.discount_amount) || 0;
      appliedCouponCode.value = res.data.code;
      couponMessage.value = `${res.data.code} applied — you saved ₹${appliedDiscount.value.toFixed(2)}!`;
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

const quickApplyCoupon = (code) => {
  couponCode.value = code;
  applyCoupon();
};

const removeCoupon = () => {
  couponCode.value = '';
  appliedCouponCode.value = '';
  appliedDiscount.value = 0;
  couponMessage.value = '';
};

const quickAddPack = async (productId) => {
  await cartStore.addToCart(productId, null, 1);
};

const handleClearBag = async () => {
  await cartStore.clearCart();
  removeCoupon();
};

// Recalculate discount automatically if cart subtotal changes
watch(() => cartStore.subtotal, async (newSubtotal) => {
  if (appliedCouponCode.value && newSubtotal > 0) {
    try {
      const res = await orderService.validateCoupon(appliedCouponCode.value, newSubtotal);
      if (res.success && res.data) {
        appliedDiscount.value = parseFloat(res.data.discount_amount) || 0;
        couponMessage.value = `${res.data.code} applied — you saved ₹${appliedDiscount.value.toFixed(2)}!`;
      }
    } catch {
      removeCoupon();
    }
  }
});

onMounted(() => {
  cartStore.fetchCart();
  productStore.fetchProducts({ sort: 'price_asc', per_page: 12 });
});
</script>
