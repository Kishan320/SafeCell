<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
      <h1 class="font-serif text-3xl font-semibold text-stone-900">
        Secure Checkout
      </h1>
      <p class="text-xs sm:text-sm text-stone-500 mt-1">
        Complete your order with SafeCell express shipping and doorstep delivery.
      </p>
    </div>

    <!-- Empty Cart Redirection -->
    <div v-if="cartStore.items.length === 0" class="text-center py-20 bg-white rounded-3xl border border-stone-200 p-8">
      <p class="text-sm font-semibold text-stone-800">Your bag is empty. Please add products before checking out.</p>
      <router-link to="/shop" class="mt-4 inline-block px-6 py-2.5 rounded-full bg-stone-900 text-white text-xs font-semibold">
        Go to Shop
      </router-link>
    </div>

    <form v-else @submit.prevent="placeOrder" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      
      <!-- Left Column: Shipping & Payment (7 cols) -->
      <div class="lg:col-span-7 space-y-8">
        
        <!-- 1. Customer / Saved Addresses -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-xs space-y-4">
          <div class="flex items-center justify-between border-b border-stone-100 pb-3">
            <h2 class="font-serif text-lg font-bold text-stone-900 flex items-center space-x-2">
              <span class="w-6 h-6 rounded-full bg-stone-900 text-white text-xs flex items-center justify-center font-sans">1</span>
              <span>Shipping Address</span>
            </h2>
            <router-link v-if="!authStore.isAuthenticated" to="/login" class="text-xs text-stone-600 underline">
              Already have an account? Sign in
            </router-link>
          </div>

          <!-- Saved Address Selector (if logged in and has addresses) -->
          <div v-if="savedAddresses.length > 0" class="space-y-2 mb-4">
            <label class="text-xs font-bold text-stone-700">Choose from Saved Addresses:</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div
                v-for="addr in savedAddresses"
                :key="addr.id"
                @click="populateAddress(addr)"
                class="p-3 rounded-xl border text-xs cursor-pointer transition"
                :class="selectedAddressId === addr.id ? 'border-stone-900 bg-stone-50 font-medium' : 'border-stone-200 hover:border-stone-400'"
              >
                <div class="flex items-center justify-between mb-1">
                  <span class="font-bold text-stone-900">{{ addr.name }}</span>
                  <span class="text-[10px] uppercase font-bold text-stone-500 bg-stone-200 px-1.5 py-0.5 rounded">{{ addr.address_type }}</span>
                </div>
                <p class="text-stone-600 truncate">{{ addr.address_line_1 }}</p>
                <p class="text-stone-600">{{ addr.city }}, {{ addr.state }} - {{ addr.postal_code }}</p>
                <p class="text-stone-500 text-[11px] mt-1">{{ addr.phone }}</p>
              </div>
            </div>
            <div class="pt-2 text-right">
              <button
                type="button"
                @click="resetAddressForm"
                class="text-xs text-stone-500 hover:text-stone-900 underline font-medium"
              >
                + Enter a new address instead
              </button>
            </div>
          </div>

          <!-- Address Form Fields -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div class="sm:col-span-2">
              <label class="block font-semibold text-stone-700 mb-1">Full Recipient Name *</label>
              <input
                v-model="form.name"
                required
                type="text"
                placeholder="e.g. Priya Sharma"
                class="w-full p-2.5 bg-[#FAF7F2] border border-stone-300 rounded-xl outline-none focus:border-stone-900"
              />
            </div>

            <div>
              <label class="block font-semibold text-stone-700 mb-1">Mobile Phone (for delivery SMS) *</label>
              <input
                v-model="form.phone"
                required
                type="tel"
                placeholder="10-digit mobile number"
                class="w-full p-2.5 bg-[#FAF7F2] border border-stone-300 rounded-xl outline-none focus:border-stone-900"
              />
            </div>

            <div>
              <label class="block font-semibold text-stone-700 mb-1">Email Address (for order tracking) *</label>
              <input
                v-model="form.email"
                required
                type="email"
                placeholder="priya@example.com"
                class="w-full p-2.5 bg-[#FAF7F2] border border-stone-300 rounded-xl outline-none focus:border-stone-900"
              />
            </div>

            <div class="sm:col-span-2">
              <label class="block font-semibold text-stone-700 mb-1">Street Address / House No / Apartment *</label>
              <input
                v-model="form.address_line_1"
                required
                type="text"
                placeholder="Flat / Floor / Building name"
                class="w-full p-2.5 bg-[#FAF7F2] border border-stone-300 rounded-xl outline-none focus:border-stone-900"
              />
            </div>

            <div class="sm:col-span-2">
              <label class="block font-semibold text-stone-700 mb-1">Area / Landmark (Optional)</label>
              <input
                v-model="form.address_line_2"
                type="text"
                placeholder="Near landmark or cross road"
                class="w-full p-2.5 bg-[#FAF7F2] border border-stone-300 rounded-xl outline-none focus:border-stone-900"
              />
            </div>

            <div>
              <label class="block font-semibold text-stone-700 mb-1">City *</label>
              <input
                v-model="form.city"
                required
                type="text"
                placeholder="e.g. Mumbai, Bangalore"
                class="w-full p-2.5 bg-[#FAF7F2] border border-stone-300 rounded-xl outline-none focus:border-stone-900"
              />
            </div>

            <div>
              <label class="block font-semibold text-stone-700 mb-1">State *</label>
              <input
                v-model="form.state"
                required
                type="text"
                placeholder="e.g. Maharashtra, Karnataka"
                class="w-full p-2.5 bg-[#FAF7F2] border border-stone-300 rounded-xl outline-none focus:border-stone-900"
              />
            </div>

            <div>
              <label class="block font-semibold text-stone-700 mb-1">PIN / Postal Code *</label>
              <input
                v-model="form.postal_code"
                required
                type="text"
                placeholder="6-digit PIN code"
                class="w-full p-2.5 bg-[#FAF7F2] border border-stone-300 rounded-xl outline-none focus:border-stone-900"
              />
            </div>

            <div>
              <label class="block font-semibold text-stone-700 mb-1">Country</label>
              <input
                v-model="form.country"
                disabled
                type="text"
                class="w-full p-2.5 bg-stone-100 border border-stone-300 rounded-xl text-stone-600 outline-none"
              />
            </div>
          </div>
        </div>

        <!-- 2. Payment Method -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-xs space-y-4">
          <h2 class="font-serif text-lg font-bold text-stone-900 flex items-center space-x-2 border-b border-stone-100 pb-3">
            <span class="w-6 h-6 rounded-full bg-stone-900 text-white text-xs flex items-center justify-center font-sans">2</span>
            <span>Payment Options</span>
          </h2>

          <div class="space-y-3">
            <!-- Cash on Delivery -->
            <label
              class="flex items-start p-4 rounded-2xl border cursor-pointer transition"
              :class="paymentMethod === 'cod' ? 'border-stone-900 bg-stone-50/80 shadow-xs' : 'border-stone-200 hover:border-stone-300'"
            >
              <input
                type="radio"
                name="payment_method"
                value="cod"
                v-model="paymentMethod"
                class="mt-1 accent-stone-900"
              />
              <div class="ml-3">
                <div class="flex items-center space-x-2">
                  <span class="text-sm font-bold text-stone-900">Cash on Delivery (COD)</span>
                  <span class="px-2 py-0.5 rounded-full bg-[#EBC8C5] text-stone-900 text-[10px] font-bold">Recommended</span>
                </div>
                <p class="text-xs text-stone-500 mt-0.5">Pay via cash or UPI QR code to the delivery courier upon arrival.</p>
              </div>
            </label>

            <!-- Razorpay Online -->
            <label
              class="flex items-start p-4 rounded-2xl border cursor-pointer transition"
              :class="paymentMethod === 'razorpay' ? 'border-stone-900 bg-stone-50/80 shadow-xs' : 'border-stone-200 hover:border-stone-300'"
            >
              <input
                type="radio"
                name="payment_method"
                value="razorpay"
                v-model="paymentMethod"
                class="mt-1 accent-stone-900"
              />
              <div class="ml-3">
                <span class="text-sm font-bold text-stone-900">Razorpay (Cards, UPI, NetBanking, Wallets)</span>
                <p class="text-xs text-stone-500 mt-0.5">Pay securely with Google Pay, PhonePe, Paytm, RuPay, Visa, Mastercard.</p>
              </div>
            </label>
          </div>
        </div>

        <!-- 3. Delivery Notes (Optional) -->
        <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-xs">
          <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">
            Delivery Instructions (Optional)
          </label>
          <textarea
            v-model="orderNotes"
            rows="2"
            placeholder="e.g. Leave with security, call before delivery"
            class="w-full text-xs p-3 bg-[#FAF7F2] border border-stone-300 rounded-xl outline-none focus:border-stone-900"
          ></textarea>
        </div>
      </div>

      <!-- Right Column: Order Review & Total (5 cols) -->
      <div class="lg:col-span-5 bg-white p-6 sm:p-8 rounded-3xl border border-stone-200 shadow-sm space-y-6 sticky top-24">
        <h3 class="font-serif text-lg font-bold text-stone-900 border-b border-stone-100 pb-3">
          Your Items ({{ cartStore.itemsCount }})
        </h3>

        <!-- Mini items scroll -->
        <div class="max-h-60 overflow-y-auto space-y-3 pr-1">
          <div
            v-for="item in cartStore.items"
            :key="item.id"
            class="flex items-center space-x-3 text-xs py-1"
          >
            <div class="w-12 h-12 rounded-lg bg-[#FAF7F2] p-1 flex-shrink-0 flex items-center justify-center border border-stone-100">
              <img :src="item.image" :alt="item.name" class="max-h-full max-w-full object-contain" />
            </div>
            <div class="flex-1 min-w-0">
              <p class="font-serif font-semibold text-stone-900 truncate">{{ item.name }}</p>
              <p class="text-stone-500 text-[11px]">Qty: {{ item.quantity }} • {{ item.formatted_price }}</p>
            </div>
            <span class="font-bold text-stone-900">{{ item.formatted_subtotal }}</span>
          </div>
        </div>

        <!-- Promo Code Input -->
        <div class="pt-4 border-t border-stone-100 space-y-2">
          <div class="flex space-x-2">
            <input
              v-model="couponCode"
              placeholder="Promo Code (SAFECELL10)"
              class="flex-1 text-xs uppercase px-3 py-2 bg-[#FAF7F2] border border-stone-300 rounded-xl outline-none"
            />
            <button
              type="button"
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
        <div class="space-y-2.5 text-xs pt-4 border-t border-stone-100">
          <div class="flex justify-between text-stone-600">
            <span>Subtotal</span>
            <span class="font-bold text-stone-900">{{ cartStore.formattedSubtotal }}</span>
          </div>
          <div v-if="appliedDiscount > 0" class="flex justify-between text-emerald-600 font-semibold">
            <span>Promo Code ({{ appliedCouponCode }})</span>
            <span>- ₹{{ appliedDiscount.toFixed(2) }}</span>
          </div>
          <div class="flex justify-between text-stone-600">
            <span>Express Shipping</span>
            <span class="font-bold text-stone-900">{{ shippingFee === 0 ? 'Free' : ('₹' + shippingFee.toFixed(2)) }}</span>
          </div>
          <div class="flex justify-between text-base font-bold text-stone-900 pt-3 border-t border-stone-200">
            <span>Grand Total</span>
            <span class="text-2xl">₹{{ grandTotal.toFixed(2) }}</span>
          </div>
        </div>

        <!-- Submit Button -->
        <button
          type="submit"
          :disabled="placingOrder"
          class="w-full py-4 rounded-full bg-stone-900 text-white font-bold text-sm hover:bg-black transition shadow-xl hover:scale-[1.01] disabled:bg-stone-400 flex items-center justify-center space-x-2"
        >
          <span v-if="placingOrder">Processing Order...</span>
          <span v-else>Confirm & Place Order • ₹{{ grandTotal.toFixed(2) }}</span>
        </button>

        <p class="text-[11px] text-center text-stone-500">
          By placing your order, you agree to SafeCell's
          <router-link to="/policies/terms" class="underline">Terms</router-link> and
          <router-link to="/policies/privacy" class="underline">Privacy Policy</router-link>.
        </p>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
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
      router.push(`/order-success/${res.data.order.order_number}`);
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
