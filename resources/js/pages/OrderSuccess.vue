<template>
  <div class="max-w-3xl mx-auto px-4 py-12 sm:py-16">
    <!-- Success Badge -->
    <div class="text-center">
      <div class="w-16 h-16 rounded-full bg-[#EAF6F1] text-[#26966F] flex items-center justify-center mx-auto mb-6">
        <CheckCircle2 class="w-8 h-8" />
      </div>

      <p class="text-[11px] font-medium tracking-[0.14em] uppercase text-[#AD626D]">Order Confirmed</p>
      <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] mt-2">
        Thank You for Your Order!
      </h1>
      <p class="text-sm text-[#726161] mt-2 max-w-md mx-auto">
        Your cellular skincare ritual has been registered. We are preparing your fresh batch for express dispatch.
      </p>
    </div>

    <div
      v-if="loading && !order"
      class="bg-white rounded-xl p-8 border border-[#F0E4E2] mt-8 text-center text-sm text-[#726161]"
    >
      Loading your order details…
    </div>

    <div
      v-else-if="!order"
      class="rounded-xl border border-dashed border-[#E6D6D3] bg-white py-14 px-6 mt-8 text-center"
    >
      <div class="w-12 h-12 rounded-full bg-[#F9F2F0] text-[#C77D87] flex items-center justify-center mx-auto mb-4">
        <PackageSearch class="w-6 h-6" />
      </div>
      <h2 class="font-serif text-2xl font-semibold text-[#292323]">Order not found</h2>
      <p class="text-sm text-[#726161] mt-2 max-w-sm mx-auto">
        We couldn't find this order. It may belong to a different account.
      </p>
      <router-link
        to="/account/orders"
        class="mt-6 inline-block px-5 py-2.5 rounded-lg text-sm font-medium bg-[#292323] text-white hover:bg-[#3F3636] transition-colors"
      >
        Go to My Orders →
      </router-link>
    </div>

    <!-- Order Details -->
    <div v-else class="space-y-6 mt-8">
      <!-- Order Summary Card -->
      <div class="bg-white rounded-xl p-6 sm:p-8 border border-[#F0E4E2]">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pb-5 border-b border-[#F0E4E2]">
          <div>
            <span class="text-[11px] font-medium tracking-wide uppercase text-[#726161]">Order Number</span>
            <p class="font-mono text-sm font-semibold text-[#292323] break-all mt-1">{{ order.order_number }}</p>
          </div>
          <div>
            <span class="text-[11px] font-medium tracking-wide uppercase text-[#726161]">Order Date</span>
            <p class="text-sm font-semibold text-[#292323] mt-1">{{ formatDate(order.created_at) }}</p>
          </div>
          <div>
            <span class="text-[11px] font-medium tracking-wide uppercase text-[#726161]">Order Status</span>
            <p class="text-xs font-medium mt-1.5 inline-block px-2.5 py-0.5 rounded-full capitalize" :class="statusClass(order.order_status)">
              {{ statusLabel(order.order_status) }}
            </p>
          </div>
          <div>
            <span class="text-[11px] font-medium tracking-wide uppercase text-[#726161]">Payment Status</span>
            <p class="text-xs font-medium mt-1.5 inline-block px-2.5 py-0.5 rounded-full capitalize" :class="paymentStatusClass(order.payment_status)">
              {{ paymentStatusLabel(order) }}
            </p>
          </div>
        </div>

        <!-- Items -->
        <div class="pt-5">
          <p class="text-[11px] font-medium tracking-wide uppercase text-[#726161] mb-4">Items in this order ({{ order.items?.length || 0 }})</p>
          <div class="space-y-4 divide-y divide-[#F6ECEA]">
            <div
              v-for="item in order.items"
              :key="item.id"
              class="flex items-center gap-4 pt-1"
            >
              <img
                :src="item.product_image || '/storage/def.png'"
                :alt="item.product_name"
                class="w-16 h-16 rounded-lg object-cover border border-[#F0E4E2] bg-[#F9F2F0] flex-shrink-0"
                @error="$event.target.src = '/storage/def.png'"
              />
              <div class="flex-1 min-w-0">
                <p class="font-serif text-lg font-semibold text-[#292323] truncate">{{ item.product_name }}</p>
                <p class="text-[11px] text-[#9A8989] font-mono">SKU: {{ item.product_sku }}</p>
                <p class="text-xs text-[#726161]">Qty: {{ item.quantity }} × ₹{{ Number(item.price).toFixed(2) }}</p>
              </div>
              <p class="text-sm font-semibold text-[#292323] tabular-nums whitespace-nowrap">₹{{ Number(item.subtotal).toFixed(2) }}</p>
            </div>
          </div>
        </div>

        <!-- Price Summary -->
        <div class="mt-6 pt-5 border-t border-[#F0E4E2] space-y-2.5 text-sm">
          <div class="flex justify-between text-[#5C4E4E]">
            <span>Subtotal</span>
            <span class="tabular-nums font-medium text-[#292323]">₹{{ Number(order.subtotal).toFixed(2) }}</span>
          </div>
          <div v-if="Number(order.discount_amount) > 0" class="flex justify-between text-[#26966F]">
            <span>Discount {{ order.coupon_code ? `(Coupon: ${order.coupon_code})` : '' }}</span>
            <span class="tabular-nums font-medium">− ₹{{ Number(order.discount_amount).toFixed(2) }}</span>
          </div>
          <div class="flex justify-between text-[#5C4E4E]">
            <span>Shipping</span>
            <span class="tabular-nums font-medium text-[#292323]">{{ Number(order.shipping_amount) > 0 ? `₹${Number(order.shipping_amount).toFixed(2)}` : 'Complimentary' }}</span>
          </div>
          <div v-if="Number(order.tax_amount) > 0" class="flex justify-between text-[#5C4E4E]">
            <span>Tax (included)</span>
            <span class="tabular-nums font-medium text-[#292323]">₹{{ Number(order.tax_amount).toFixed(2) }}</span>
          </div>
          <div class="flex justify-between pt-3 border-t border-[#F0E4E2]">
            <span class="text-sm font-semibold text-[#292323]">Total Paid / Payable</span>
            <span class="text-xl font-semibold text-[#292323] tabular-nums">₹{{ Number(order.total_amount).toFixed(2) }}</span>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <!-- Payment Details -->
        <div class="bg-white rounded-xl p-6 border border-[#F0E4E2]">
          <p class="text-[11px] font-medium tracking-wide uppercase text-[#726161] mb-4">Payment Details</p>
          <div class="space-y-3 text-sm">
            <div class="flex justify-between gap-3">
              <span class="text-[#726161]">Method</span>
              <span class="font-medium text-[#292323] text-right">{{ methodLabel(order.payment_method) }}</span>
            </div>
            <div class="flex justify-between gap-3">
              <span class="text-[#726161]">Payment Status</span>
              <span class="font-medium" :class="paymentStatusTextClass(order.payment_status)">
                {{ paymentStatusLabel(order) }}
              </span>
            </div>
            <div v-if="Number(order.total_amount) > 0" class="flex justify-between gap-3">
              <span class="text-[#726161]">Amount</span>
              <span class="font-medium text-[#292323] tabular-nums">₹{{ Number(order.total_amount).toFixed(2) }}</span>
            </div>
            <div v-for="payment in order.payments" :key="payment.id" class="flex justify-between gap-3">
              <span class="text-[#726161]">Transaction ID</span>
              <span class="font-mono text-xs text-[#292323] break-all text-right">{{ payment.transaction_id }}</span>
            </div>
            <p v-if="order.payment_method === 'cod'" class="text-[11px] text-[#726161] bg-[#FDF5F3] border border-[#F0E4E2] rounded-lg p-3 leading-relaxed">
              Keep ₹{{ Number(order.total_amount).toFixed(2) }} ready at the time of delivery. Our delivery partner also accepts UPI.
            </p>
          </div>
        </div>

        <!-- Shipping Address -->
        <div class="bg-white rounded-xl p-6 border border-[#F0E4E2]">
          <p class="text-[11px] font-medium tracking-wide uppercase text-[#726161] mb-4">Delivery Address</p>
          <div v-if="shippingAddress" class="text-sm text-[#5C4E4E] space-y-1">
            <p class="font-semibold text-[#292323]">{{ shippingAddress.name }}</p>
            <p>{{ shippingAddress.address_line_1 }}</p>
            <p v-if="shippingAddress.address_line_2">{{ shippingAddress.address_line_2 }}</p>
            <p>{{ shippingAddress.city }}, {{ shippingAddress.state }} {{ shippingAddress.postal_code }}</p>
            <p>{{ shippingAddress.country }}</p>
            <p class="pt-1">📞 {{ shippingAddress.phone }}</p>
            <p v-if="shippingAddress.email">✉️ {{ shippingAddress.email }}</p>
          </div>
          <p v-else class="text-sm text-[#726161]">No address recorded.</p>
          <div class="mt-4 pt-3 border-t border-[#F6ECEA] text-xs text-[#726161]">
            <span class="font-medium text-[#292323]">Estimated Delivery:</span> 3 – 5 business days
          </div>
        </div>
      </div>

      <!-- Order Timeline -->
      <div v-if="order.status_histories?.length" class="bg-white rounded-xl p-6 sm:p-8 border border-[#F0E4E2]">
        <p class="text-[11px] font-medium tracking-wide uppercase text-[#726161] mb-4">Order Activity</p>
        <ol class="space-y-4">
          <li v-for="history in order.status_histories" :key="history.id" class="flex gap-3 text-sm">
            <span class="w-2 h-2 rounded-full bg-[#C77D87] mt-1.5 flex-shrink-0"></span>
            <div>
              <p class="font-medium text-[#292323]">{{ statusLabel(history.status) }}</p>
              <p v-if="history.comment" class="text-xs text-[#726161]">{{ history.comment }}</p>
              <p class="text-[11px] text-[#9A8989]">{{ formatDateTime(history.created_at) }}</p>
            </div>
          </li>
        </ol>
      </div>

      <!-- What happens next -->
      <div class="bg-white rounded-xl p-6 sm:p-8 border border-[#F0E4E2]">
        <div class="text-xs text-[#726161] space-y-2">
          <p class="text-[11px] font-medium tracking-wide uppercase text-[#726161] mb-1">What happens next?</p>
          <p>• A confirmation email has been dispatched with order receipt and tracking link.</p>
          <p>• Our lab specialists will quality check each bottle before hermetically packaging.</p>
          <p>• You will receive SMS alerts when your package is out for delivery.</p>
        </div>
      </div>

      <!-- Actions -->
      <div class="flex flex-col sm:flex-row gap-3">
        <router-link
          to="/account/orders"
          class="flex-1 text-center px-5 py-2.5 rounded-lg text-sm font-medium bg-[#292323] text-white hover:bg-[#3F3636] transition-colors"
        >
          View in My Account →
        </router-link>
        <router-link
          to="/shop"
          class="flex-1 text-center px-5 py-2.5 rounded-lg text-sm font-medium bg-white text-[#292323] border border-[#E4D3CF] hover:border-[#C77D87] hover:text-[#B26772] transition-colors"
        >
          Continue Shopping
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import { CheckCircle2, PackageSearch } from 'lucide-vue-next';
import orderService from '@/services/orderService';

const route = useRoute();
const order = ref(route.state?.order || window.history.state?.order || null);
const loading = ref(false);

const shippingAddress = computed(() => {
  const list = order.value?.addresses || [];
  return list.find((a) => a.type === 'shipping') || list[0] || null;
});

const statusMap = {
  pending: { label: 'Pending', class: 'bg-[#FBF3E4] text-[#C98722]' },
  processing: { label: 'Processing', class: 'bg-[#EEF5F8] text-[#4E7D96]' },
  shipped: { label: 'Shipped', class: 'bg-[#EEF5F8] text-[#4E7D96]' },
  out_for_delivery: { label: 'Out for Delivery', class: 'bg-[#EEF5F8] text-[#4E7D96]' },
  delivered: { label: 'Delivered', class: 'bg-[#EAF6F1] text-[#26966F]' },
  cancelled: { label: 'Cancelled', class: 'bg-[#FCEEEE] text-[#DC5656]' },
};

const statusLabel = (status) => statusMap[status]?.label || (status ? status.replace(/_/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase()) : '—');
const statusClass = (status) => statusMap[status]?.class || 'bg-[#F9F2F0] text-[#726161]';

const paymentStatusMap = {
  pending: { label: 'Pending', class: 'bg-[#FBF3E4] text-[#C98722]', text: 'text-[#C98722]' },
  paid: { label: 'Paid', class: 'bg-[#EAF6F1] text-[#26966F]', text: 'text-[#26966F]' },
  completed: { label: 'Paid', class: 'bg-[#EAF6F1] text-[#26966F]', text: 'text-[#26966F]' },
  failed: { label: 'Failed', class: 'bg-[#FCEEEE] text-[#DC5656]', text: 'text-[#DC5656]' },
  cancelled: { label: 'Cancelled', class: 'bg-[#FCEEEE] text-[#DC5656]', text: 'text-[#DC5656]' },
  refunded: { label: 'Refunded', class: 'bg-[#F9F2F0] text-[#726161]', text: 'text-[#726161]' },
};

const paymentStatusLabel = (o) => {
  if (o.payment_method === 'cod' && o.payment_status === 'pending') return 'Pay on Delivery';
  return paymentStatusMap[o.payment_status]?.label || (o.payment_status || '—');
};
const paymentStatusClass = (status) => paymentStatusMap[status]?.class || 'bg-[#F9F2F0] text-[#726161]';
const paymentStatusTextClass = (status) => paymentStatusMap[status]?.text || 'text-[#292323]';

const methodLabel = (method) => ({ cod: 'Cash on Delivery', razorpay: 'Razorpay (UPI / Card / NetBanking)' }[method] || method);

const formatDate = (value) =>
  value ? new Date(value).toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' }) : '—';

const formatDateTime = (value) =>
  value ? new Date(value).toLocaleString('en-IN', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '—';

onMounted(async () => {
  const orderNumber = route.params.orderNumber;
  if (!orderNumber) return;

  loading.value = true;
  try {
    const res = await orderService.getOrderByNumber(orderNumber);
    if (res.success && res.data) {
      order.value = res.data;
    }
  } catch (err) {
    // keep history-state order as fallback; otherwise page shows not-found
  } finally {
    loading.value = false;
  }
});
</script>
