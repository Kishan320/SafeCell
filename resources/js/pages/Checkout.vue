<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    <!-- Page Header -->
    <div class="mb-8">
      <p class="text-[11px] font-medium tracking-[0.14em] uppercase text-[#AD626D]">Secure Checkout</p>
      <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] mt-1">
        Complete Your Ritual
      </h1>
      <p class="text-sm text-[#726161] mt-1">
        Complete your order with SafeCell express shipping and doorstep delivery.
      </p>
    </div>

    <!-- Empty Cart Redirection -->
    <div
      v-if="cartStore.items.length === 0"
      class="rounded-xl border border-dashed border-[#E6D6D3] bg-white py-14 px-6 text-center"
    >
      <div class="w-12 h-12 rounded-full bg-[#F9F2F0] text-[#C77D87] flex items-center justify-center mx-auto mb-4">
        <ShoppingBag class="w-6 h-6" />
      </div>
      <h2 class="font-serif text-2xl font-semibold text-[#292323]">Your bag is empty</h2>
      <p class="text-sm text-[#726161] mt-2 max-w-sm mx-auto">Please add products before checking out.</p>
      <router-link
        to="/shop"
        class="mt-6 inline-block px-5 py-2.5 rounded-lg text-sm font-medium bg-[#292323] text-white hover:bg-[#3F3636] transition-colors"
      >
        Go to Shop
      </router-link>
    </div>

    <form v-else @submit.prevent="placeOrder" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

      <!-- Left Column: Shipping & Payment (7 cols) -->
      <div class="lg:col-span-7 space-y-6">

        <!-- 1. Customer / Saved Addresses -->
        <div class="bg-white p-6 sm:p-8 rounded-xl border border-[#F0E4E2] space-y-4">
          <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#F0E4E2] pb-3">
            <h2 class="font-serif text-2xl font-semibold text-[#292323] flex items-center gap-2.5">
              <span class="w-7 h-7 rounded-full bg-[#FDF5F3] text-[#AD626D] text-xs flex items-center justify-center font-semibold tabular-nums shrink-0">1</span>
              <span>Shipping Address</span>
            </h2>
            <router-link v-if="!authStore.isAuthenticated" to="/login" class="text-xs text-[#AD626D] hover:underline">
              Already have an account? Sign in
            </router-link>
          </div>

          <!-- Saved Address Selector (if logged in and has addresses) -->
          <div v-if="savedAddresses.length > 0" class="space-y-2 mb-4">
            <label class="text-xs font-medium text-[#726161]">Choose from Saved Addresses:</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <button
                v-for="addr in savedAddresses"
                :key="addr.id"
                type="button"
                @click="populateAddress(addr)"
                class="p-3.5 rounded-xl border text-left text-xs cursor-pointer transition-colors"
                :class="selectedAddressId === addr.id ? 'border-[#C77D87] bg-[#FFF9F7]' : 'border-[#E4D3CF] bg-white hover:border-[#C77D87]'"
              >
                <div class="flex items-center justify-between gap-2 mb-1">
                  <span class="font-semibold text-[#292323]">{{ addr.name }}</span>
                  <span class="text-[10px] uppercase font-medium tracking-wide text-[#726161] bg-[#F9F2F0] px-2 py-0.5 rounded-full">{{ addr.address_type }}</span>
                </div>
                <p class="text-[#5C4E4E] truncate">{{ addr.address_line_1 }}</p>
                <p class="text-[#5C4E4E]">{{ addr.city }}, {{ addr.state }} - {{ addr.postal_code }}</p>
                <p class="text-[#9A8989] mt-1 tabular-nums">{{ addr.phone }}</p>
              </button>
            </div>
            <div class="pt-2 text-right">
              <button
                type="button"
                @click="resetAddressForm"
                class="text-xs text-[#726161] hover:text-[#B26772] underline font-medium cursor-pointer"
              >
                + Enter a new address instead
              </button>
            </div>
          </div>

          <!-- Address Form Fields -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Full Recipient Name *</label>
              <input
                v-model="form.name"
                required
                type="text"
                placeholder="e.g. Priya Sharma"
                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
              />
            </div>

            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Mobile Phone (for delivery SMS) *</label>
              <input
                v-model="form.phone"
                required
                type="tel"
                placeholder="10-digit mobile number"
                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
              />
            </div>

            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Email Address (for order tracking) *</label>
              <input
                v-model="form.email"
                required
                type="email"
                placeholder="priya@example.com"
                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
              />
            </div>

            <div class="sm:col-span-2">
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Street Address / House No / Apartment *</label>
              <input
                v-model="form.address_line_1"
                required
                type="text"
                placeholder="Flat / Floor / Building name"
                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
              />
            </div>

            <div class="sm:col-span-2">
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Area / Landmark (Optional)</label>
              <input
                v-model="form.address_line_2"
                type="text"
                placeholder="Near landmark or cross road"
                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
              />
            </div>

            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">City *</label>
              <input
                v-model="form.city"
                required
                type="text"
                placeholder="e.g. Mumbai, Bangalore"
                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
              />
            </div>

            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">State *</label>
              <input
                v-model="form.state"
                required
                type="text"
                placeholder="e.g. Maharashtra, Karnataka"
                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
              />
            </div>

            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">PIN / Postal Code *</label>
              <input
                v-model="form.postal_code"
                required
                type="text"
                placeholder="6-digit PIN code"
                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
              />
            </div>

            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Country</label>
              <input
                v-model="form.country"
                disabled
                type="text"
                class="w-full rounded-lg border border-[#E4D3CF] bg-[#F9F2F0] px-3.5 py-2.5 text-sm text-[#726161] outline-none"
              />
            </div>
          </div>
        </div>

        <!-- 2. Payment Method -->
        <div class="bg-white p-6 sm:p-8 rounded-xl border border-[#F0E4E2] space-y-4">
          <h2 class="font-serif text-2xl font-semibold text-[#292323] flex items-center gap-2.5 border-b border-[#F0E4E2] pb-3">
            <span class="w-7 h-7 rounded-full bg-[#FDF5F3] text-[#AD626D] text-xs flex items-center justify-center font-semibold tabular-nums shrink-0">2</span>
            <span>Payment Options</span>
          </h2>

          <div class="space-y-3">
            <!-- Cash on Delivery -->
            <label
              class="flex items-start p-4 rounded-xl border cursor-pointer transition-colors"
              :class="paymentMethod === 'cod' ? 'border-[#C77D87] bg-[#FFF9F7]' : 'border-[#E4D3CF] bg-white hover:border-[#E2CBC7]'"
            >
              <input
                type="radio"
                name="payment_method"
                value="cod"
                v-model="paymentMethod"
                class="mt-1 accent-[#C77D87]"
              />
              <div class="ml-3">
                <div class="flex flex-wrap items-center gap-2">
                  <span class="text-sm font-semibold text-[#292323]">Cash on Delivery (COD)</span>
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#FDF5F3] text-[#AD626D]">Recommended</span>
                </div>
                <p class="text-xs text-[#726161] mt-0.5">Pay via cash or UPI QR code to the delivery courier upon arrival.</p>
              </div>
            </label>

            <!-- Razorpay Online -->
            <label
              class="flex items-start p-4 rounded-xl border cursor-pointer transition-colors"
              :class="paymentMethod === 'razorpay' ? 'border-[#C77D87] bg-[#FFF9F7]' : 'border-[#E4D3CF] bg-white hover:border-[#E2CBC7]'"
            >
              <input
                type="radio"
                name="payment_method"
                value="razorpay"
                v-model="paymentMethod"
                class="mt-1 accent-[#C77D87]"
              />
              <div class="ml-3">
                <span class="text-sm font-semibold text-[#292323]">Razorpay (Cards, UPI, NetBanking, Wallets)</span>
                <p class="text-xs text-[#726161] mt-0.5">Pay securely with Google Pay, PhonePe, Paytm, RuPay, Visa, Mastercard.</p>
              </div>
            </label>
          </div>
        </div>

        <!-- 3. Delivery Notes (Optional) -->
        <div class="bg-white p-6 rounded-xl border border-[#F0E4E2]">
          <label class="block text-xs font-medium text-[#726161] mb-1.5">
            Delivery Instructions (Optional)
          </label>
          <textarea
            v-model="orderNotes"
            rows="2"
            placeholder="e.g. Leave with security, call before delivery"
            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
          ></textarea>
        </div>
      </div>

      <!-- Right Column: Order Review & Total (5 cols) -->
      <div class="lg:col-span-5 bg-white p-6 sm:p-8 rounded-xl border border-[#F0E4E2] space-y-6 sticky top-24">
        <h3 class="font-serif text-xl font-semibold text-[#292323] pb-3 border-b border-[#F0E4E2]">
          Your Items ({{ cartStore.itemsCount }})
        </h3>

        <!-- Mini items scroll -->
        <div class="max-h-60 overflow-y-auto space-y-3 pr-1 divide-y divide-[#F6ECEA]">
          <div
            v-for="item in cartStore.items"
            :key="item.id"
            class="flex items-center gap-3 text-xs py-2"
          >
            <div class="w-12 h-12 rounded-lg bg-[#F9F2F0] p-1 flex-shrink-0 flex items-center justify-center border border-[#F0E4E2] overflow-hidden">
              <img :src="item.image" :alt="item.name" class="max-h-full max-w-full object-contain" />
            </div>
            <div class="flex-1 min-w-0">
              <p class="font-medium text-[#292323] truncate">{{ item.name }}</p>
              <p class="text-[#726161] text-[11px]">Qty: {{ item.quantity }} • {{ item.formatted_price }}</p>
            </div>
            <span class="font-semibold text-[#292323] tabular-nums">{{ item.formatted_subtotal }}</span>
          </div>
        </div>

        <!-- Promo Code Input -->
        <div class="pt-4 border-t border-[#F0E4E2] space-y-2">
          <div class="flex gap-2">
            <input
              v-model="couponCode"
              placeholder="Promo Code (SAFECELL10)"
              class="flex-1 rounded-lg border border-[#E4D3CF] bg-white px-3 py-2 text-xs uppercase text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
            />
            <button
              type="button"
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
        <div class="space-y-2.5 text-sm pt-4 border-t border-[#F0E4E2]">
          <div class="flex justify-between text-[#5C4E4E]">
            <span>Subtotal</span>
            <span class="font-medium text-[#292323] tabular-nums">{{ cartStore.formattedSubtotal }}</span>
          </div>
          <div v-if="appliedDiscount > 0" class="flex justify-between text-[#26966F]">
            <span>Promo Code ({{ appliedCouponCode }})</span>
            <span class="font-medium tabular-nums">− ₹{{ appliedDiscount.toFixed(2) }}</span>
          </div>
          <div class="flex justify-between text-[#5C4E4E]">
            <span>Express Shipping</span>
            <span class="font-medium text-[#292323] tabular-nums">{{ shippingFee === 0 ? 'Complimentary' : ('₹' + shippingFee.toFixed(2)) }}</span>
          </div>
          <div class="flex justify-between pt-3 border-t border-[#F0E4E2]">
            <span class="text-sm font-semibold text-[#292323]">Grand Total</span>
            <span class="text-xl font-semibold text-[#292323] tabular-nums">₹{{ grandTotal.toFixed(2) }}</span>
          </div>
        </div>

        <!-- Submit Button -->
        <button
          type="submit"
          :disabled="placingOrder"
          class="w-full px-5 py-3.5 rounded-lg text-sm font-medium bg-[#292323] text-white hover:bg-[#3F3636] transition-colors disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
        >
          <span v-if="placingOrder">Processing Order...</span>
          <span v-else>Confirm & Place Order • ₹{{ grandTotal.toFixed(2) }}</span>
        </button>

        <p class="text-[11px] text-center text-[#726161]">
          By placing your order, you agree to SafeCell's
          <router-link to="/policies/terms" class="underline hover:text-[#B26772]">Terms</router-link> and
          <router-link to="/policies/privacy" class="underline hover:text-[#B26772]">Privacy Policy</router-link>.
        </p>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { ShoppingBag } from 'lucide-vue-next';
import { useCartStore } from '@/stores/cartStore';
import { useAuthStore } from '@/stores/authStore';
import { useToastStore } from '@/stores/toastStore';
import orderService from '@/services/orderService';
import addressService from '@/services/addressService';

const route = useRoute();
const router = useRouter();
const cartStore = useCartStore();
const authStore = useAuthStore();
const toast = useToastStore();

const paymentMethod = ref('cod');
const orderNotes = ref('');
const placingOrder = ref(false);

const savedAddresses = ref([]);
const selectedAddressId = ref(null);

const form = ref({
  name: authStore.user?.name || '',
  phone: authStore.user?.phone || '',
  email: authStore.user?.email || '',
  address_line_1: '',
  address_line_2: '',
  city: '',
  state: '',
  postal_code: '',
  country: 'India',
});

// Coupons
const couponCode = ref(route.query.coupon || '');
const appliedCouponCode = ref('');
const appliedDiscount = ref(0);
const validatingCoupon = ref(false);
const couponMessage = ref('');

const shippingFee = computed(() => {
  const currentSub = cartStore.subtotal - appliedDiscount.value;
  return (currentSub >= cartStore.freeShippingMin || currentSub <= 0) ? 0 : 50;
});

const grandTotal = computed(() => {
  const sub = Math.max(0, cartStore.subtotal - appliedDiscount.value);
  return sub + shippingFee.value;
});

const populateAddress = (addr) => {
  selectedAddressId.value = addr.id;
  form.value = {
    name: addr.name,
    phone: addr.phone,
    email: addr.email || authStore.user?.email || '',
    address_line_1: addr.address_line_1,
    address_line_2: addr.address_line_2 || '',
    city: addr.city,
    state: addr.state,
    postal_code: addr.postal_code,
    country: addr.country || 'India',
  };
};

const resetAddressForm = () => {
  selectedAddressId.value = null;
  form.value = {
    name: authStore.user?.name || '',
    phone: authStore.user?.phone || '',
    email: authStore.user?.email || '',
    address_line_1: '',
    address_line_2: '',
    city: '',
    state: '',
    postal_code: '',
    country: 'India',
  };
};

const applyCoupon = async () => {
  if (!couponCode.value.trim()) return;
  validatingCoupon.value = true;
  couponMessage.value = '';
  try {
    const res = await orderService.validateCoupon(couponCode.value.trim(), cartStore.subtotal);
    if (res.success && res.data) {
      appliedDiscount.value = res.data.discount_amount || 0;
      appliedCouponCode.value = res.data.code;
      couponMessage.value = `Applied ${res.data.code}! Saved ₹${appliedDiscount.value.toFixed(2)}`;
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

const placeOrder = async () => {
  placingOrder.value = true;
  try {
    const payload = {
      address: { ...form.value },
      payment_method: paymentMethod.value,
      coupon_code: appliedCouponCode.value || null,
      notes: orderNotes.value || null,
    };

    const res = await orderService.createOrder(payload);
    if (res.success && res.data?.order) {
      toast.success('Your order has been placed successfully!');
      // Refresh cart
      await cartStore.fetchCart();
      router.push({
        name: 'order-success',
        params: { orderNumber: res.data.order.order_number },
        // Hand the full order to the success page for instant display
        state: { order: JSON.parse(JSON.stringify(res.data.order)) },
      });
    } else {
      toast.error(res.message || 'Failed to place order.');
    }
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not process order. Please try again.');
  } finally {
    placingOrder.value = false;
  }
};

onMounted(async () => {
  await cartStore.fetchCart();
  if (authStore.isAuthenticated) {
    try {
      const res = await addressService.getAddresses();
      if (res.success && res.data?.length > 0) {
        savedAddresses.value = res.data;
        const defaultAddr = res.data.find(a => a.is_default) || res.data[0];
        populateAddress(defaultAddr);
      }
    } catch (err) {}
  }
  if (couponCode.value) {
    applyCoupon();
  }
});
</script>
