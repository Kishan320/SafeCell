<template>
  <div class="max-w-3xl mx-auto px-4 py-16">
    <!-- Success Badge -->
    <div class="text-center">
      <div class="w-20 h-20 rounded-full bg-positive-bg text-positive flex items-center justify-center text-3xl mx-auto mb-6 shadow-sm">
        ✓
      </div>

      <span class="text-xs uppercase tracking-wider font-bold text-primary">Order Confirmed</span>
      <h1 class="text-2xl sm:text-3xl font-bold text-foreground mt-2">
        Thank You for Your Order!
      </h1>
      <p class="text-sm text-muted-foreground mt-2 max-w-md mx-auto">
        Your cellular skincare ritual has been registered. We are preparing your fresh batch for express dispatch.
      </p>
    </div>

    <div v-if="loading && !order" class="bg-card rounded-xl p-8 border border-border mt-8 text-center text-sm text-muted-foreground">
      Loading your order details…
    </div>

    <div v-else-if="!order" class="bg-card rounded-xl p-8 border border-border mt-8 text-center">
      <p class="text-sm text-muted-foreground mb-4">We couldn't find this order. It may belong to a different account.</p>
      <router-link
        to="/account/orders"
        class="inline-block py-3 px-6 rounded-lg bg-primary text-primary-foreground text-xs font-bold hover:bg-primary/90 transition"
      >
        Go to My Orders →
      </router-link>
    </div>

    <!-- Order Details -->
    <div v-else class="space-y-6 mt-8">
      <!-- Order Summary Card -->
      <div class="bg-card rounded-xl p-6 sm:p-8 border border-border shadow-sm">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pb-5 border-b border-border">
          <div>
            <span class="text-[11px] text-muted-foreground uppercase tracking-wider">Order Number</span>
            <p class="font-mono text-sm font-bold text-foreground break-all">{{ order.order_number }}</p>
          </div>
          <div>
            <span class="text-[11px] text-muted-foreground uppercase tracking-wider">Order Date</span>
            <p class="text-sm font-bold text-foreground">{{ formatDate(order.created_at) }}</p>
          </div>
          <div>
            <span class="text-[11px] text-muted-foreground uppercase tracking-wider">Order Status</span>
            <p class="text-xs font-semibold inline-block mt-0.5 px-2.5 py-0.5 rounded-full" :class="statusClass(order.order_status)">
              {{ statusLabel(order.order_status) }}
            </p>
          </div>
          <div>
            <span class="text-[11px] text-muted-foreground uppercase tracking-wider">Payment Status</span>
            <p class="text-xs font-semibold inline-block mt-0.5 px-2.5 py-0.5 rounded-full" :class="paymentStatusClass(order.payment_status)">
              {{ paymentStatusLabel(order) }}
            </p>
          </div>
        </div>

        <!-- Items -->
        <div class="pt-5">
          <p class="text-xs font-bold text-foreground uppercase tracking-wider mb-4">Items in this order ({{ order.items?.length || 0 }})</p>
          <div class="space-y-4">
            <div
              v-for="item in order.items"
              :key="item.id"
              class="flex items-center gap-4"
            >
              <img
                :src="item.product_image || '/storage/def.png'"
                :alt="item.product_name"
                class="w-16 h-16 rounded-lg object-cover border border-border bg-muted flex-shrink-0"
                @error="$event.target.src = '/storage/def.png'"
              />
              <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-foreground truncate">{{ item.product_name }}</p>
                <p class="text-[11px] text-muted-foreground font-mono">SKU: {{ item.product_sku }}</p>
                <p class="text-xs text-muted-foreground">Qty: {{ item.quantity }} × ₹{{ Number(item.price).toFixed(2) }}</p>
              </div>
              <p class="text-sm font-bold text-foreground whitespace-nowrap">₹{{ Number(item.subtotal).toFixed(2) }}</p>
            </div>
          </div>
        </div>

        <!-- Price Summary -->
        <div class="mt-6 pt-5 border-t border-border space-y-2 text-sm">
          <div class="flex justify-between text-muted-foreground">
            <span>Subtotal</span>
            <span>₹{{ Number(order.subtotal).toFixed(2) }}</span>
          </div>
          <div v-if="Number(order.discount_amount) > 0" class="flex justify-between text-positive">
            <span>Discount {{ order.coupon_code ? `(Coupon: ${order.coupon_code})` : '' }}</span>
            <span>− ₹{{ Number(order.discount_amount).toFixed(2) }}</span>
          </div>
          <div class="flex justify-between text-muted-foreground">
            <span>Shipping</span>
            <span>{{ Number(order.shipping_amount) > 0 ? `₹${Number(order.shipping_amount).toFixed(2)}` : 'Free' }}</span>
          </div>
          <div v-if="Number(order.tax_amount) > 0" class="flex justify-between text-muted-foreground">
            <span>Tax (included)</span>
            <span>₹{{ Number(order.tax_amount).toFixed(2) }}</span>
          </div>
          <div class="flex justify-between pt-3 mt-2 border-t border-border font-bold text-foreground text-base">
            <span>Total Paid / Payable</span>
            <span>₹{{ Number(order.total_amount).toFixed(2) }}</span>
          </div>
        </div>
      </div>

      <div class="grid sm:grid-cols-2 gap-6">
        <!-- Payment Details -->
        <div class="bg-card rounded-xl p-6 border border-border shadow-sm">
          <p class="text-xs font-bold text-foreground uppercase tracking-wider mb-4">Payment Details</p>
          <div class="space-y-3 text-sm">
            <div class="flex justify-between gap-3">
              <span class="text-muted-foreground">Method</span>
              <span class="font-semibold text-foreground text-right">{{ methodLabel(order.payment_method) }}</span>
            </div>
            <div class="flex justify-between gap-3">
              <span class="text-muted-foreground">Payment Status</span>
              <span class="font-semibold" :class="paymentStatusTextClass(order.payment_status)">
                {{ paymentStatusLabel(order) }}
              </span>
            </div>
            <div v-if="Number(order.total_amount) > 0" class="flex justify-between gap-3">
              <span class="text-muted-foreground">Amount</span>
              <span class="font-semibold text-foreground">₹{{ Number(order.total_amount).toFixed(2) }}</span>
            </div>
            <div v-for="payment in order.payments" :key="payment.id" class="flex justify-between gap-3">
              <span class="text-muted-foreground">Transaction ID</span>
              <span class="font-mono text-xs text-foreground break-all text-right">{{ payment.transaction_id }}</span>
            </div>
            <p v-if="order.payment_method === 'cod'" class="text-[11px] text-muted-foreground bg-muted border border-border rounded-lg p-3">
              Keep ₹{{ Number(order.total_amount).toFixed(2) }} ready at the time of delivery. Our delivery partner also accepts UPI.
            </p>
          </div>
        </div>

        <!-- Shipping Address -->
        <div class="bg-card rounded-xl p-6 border border-border shadow-sm">
          <p class="text-xs font-bold text-foreground uppercase tracking-wider mb-4">Delivery Address</p>
          <div v-if="shippingAddress" class="text-sm text-muted-foreground space-y-1">
            <p class="font-semibold text-foreground">{{ shippingAddress.name }}</p>
            <p>{{ shippingAddress.address_line_1 }}</p>
            <p v-if="shippingAddress.address_line_2">{{ shippingAddress.address_line_2 }}</p>
            <p>{{ shippingAddress.city }}, {{ shippingAddress.state }} {{ shippingAddress.postal_code }}</p>
            <p>{{ shippingAddress.country }}</p>
            <p class="pt-1">📞 {{ shippingAddress.phone }}</p>
            <p v-if="shippingAddress.email">✉️ {{ shippingAddress.email }}</p>
          </div>
          <p v-else class="text-sm text-muted-foreground">No address recorded.</p>
          <div class="mt-4 pt-3 border-t border-border text-xs text-muted-foreground">
            <span class="font-semibold text-foreground">Estimated Delivery:</span> 3 – 5 business days
          </div>
        </div>
      </div>

      <!-- Order Timeline -->
      <div v-if="order.status_histories?.length" class="bg-card rounded-xl p-6 sm:p-8 border border-border shadow-sm">
        <p class="text-xs font-bold text-foreground uppercase tracking-wider mb-4">Order Activity</p>
        <ol class="space-y-4">
          <li v-for="history in order.status_histories" :key="history.id" class="flex gap-3 text-sm">
            <span class="w-2 h-2 rounded-full bg-primary mt-1.5 flex-shrink-0"></span>
            <div>
              <p class="font-semibold text-foreground">{{ statusLabel(history.status) }}</p>
              <p v-if="history.comment" class="text-xs text-muted-foreground">{{ history.comment }}</p>
              <p class="text-[11px] text-muted-foreground">{{ formatDateTime(history.created_at) }}</p>
            </div>
          </li>
        </ol>
      </div>

      <!-- What happens next -->
      <div class="bg-card rounded-xl p-6 sm:p-8 border border-border shadow-sm">
        <div class="text-xs text-muted-foreground space-y-2">
          <p class="font-bold text-foreground uppercase tracking-wider">What happens next?</p>
          <p>• A confirmation email has been dispatched with order receipt and tracking link.</p>
          <p>• Our lab specialists will quality check each bottle before hermetically packaging.</p>
          <p>• You will receive SMS alerts when your package is out for delivery.</p>
        </div>
      </div>

      <!-- Actions -->
      <div class="flex flex-col sm:flex-row gap-3">
        <router-link
          to="/account/orders"
          class="flex-1 text-center py-3 rounded-lg bg-primary text-primary-foreground text-xs font-bold hover:bg-primary/90 transition"
        >
          View in My Account →
        </router-link>
        <router-link
          to="/shop"
          class="flex-1 text-center py-3 rounded-lg bg-card text-foreground border border-border text-xs font-bold hover:bg-muted transition"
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
import orderService from '@/services/orderService';

const route = useRoute();
const order = ref(route.state?.order || window.history.state?.order || null);
const loading = ref(false);

const shippingAddress = computed(() => {
  const list = order.value?.addresses || [];
  return list.find((a) => a.type === 'shipping') || list[0] || null;
});

const statusMap = {
  pending: { label: 'Pending', class: 'bg-warning-bg text-warning' },
  processing: { label: 'Processing', class: 'bg-info-bg text-info' },
  shipped: { label: 'Shipped', class: 'bg-violet-bg text-violet' },
  out_for_delivery: { label: 'Out for Delivery', class: 'bg-violet-bg text-violet' },
  delivered: { label: 'Delivered', class: 'bg-positive-bg text-positive' },
  cancelled: { label: 'Cancelled', class: 'bg-danger-bg text-danger' },
};

const statusLabel = (status) => statusMap[status]?.label || (status ? status.replace(/_/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase()) : '—');
const statusClass = (status) => statusMap[status]?.class || 'bg-muted text-muted-foreground';

const paymentStatusMap = {
  pending: { label: 'Pending', class: 'bg-warning-bg text-warning', text: 'text-warning' },
  paid: { label: 'Paid', class: 'bg-positive-bg text-positive', text: 'text-positive' },
  completed: { label: 'Paid', class: 'bg-positive-bg text-positive', text: 'text-positive' },
  failed: { label: 'Failed', class: 'bg-danger-bg text-danger', text: 'text-danger' },
  cancelled: { label: 'Cancelled', class: 'bg-danger-bg text-danger', text: 'text-danger' },
  refunded: { label: 'Refunded', class: 'bg-muted text-muted-foreground', text: 'text-muted-foreground' },
};

const paymentStatusLabel = (o) => {
  if (o.payment_method === 'cod' && o.payment_status === 'pending') return 'Pay on Delivery';
  return paymentStatusMap[o.payment_status]?.label || (o.payment_status || '—');
};
const paymentStatusClass = (status) => paymentStatusMap[status]?.class || 'bg-muted text-muted-foreground';
const paymentStatusTextClass = (status) => paymentStatusMap[status]?.text || 'text-foreground';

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
