<template>
  <div>
    <div class="mb-6">
      <p class="text-[11px] font-medium tracking-wide uppercase text-[#726161] mb-1.5">
        Account
      </p>
      <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-[#292323]">
        Order History
      </h2>
    </div>

    <div v-if="loading" class="text-center py-16 text-sm text-[#726161]">
      Loading your skincare orders...
    </div>

    <div
      v-else-if="orders.length === 0"
      class="rounded-xl border border-dashed border-[#E6D6D3] bg-white py-14 px-6 text-center"
    >
      <div class="w-12 h-12 rounded-full bg-[#F9F2F0] text-[#C77D87] flex items-center justify-center mx-auto mb-4">
        <Package class="w-5 h-5" />
      </div>
      <h3 class="font-serif text-xl font-semibold text-[#292323]">No orders placed yet</h3>
      <p class="text-sm text-[#726161] mt-1">When you place an order, its real-time shipping progress will appear here.</p>
      <router-link
        to="/shop"
        class="mt-6 inline-block px-5 py-2.5 rounded-lg text-sm font-medium bg-[#C77D87] text-white hover:bg-[#B26772] transition-colors cursor-pointer"
      >
        Explore Formulations
      </router-link>
    </div>

    <div v-else class="space-y-4">
      <div
        v-for="order in orders"
        :key="order.id"
        class="rounded-xl bg-white border border-[#F0E4E2] p-5 space-y-4 transition-all duration-200 hover:shadow-md"
      >
        <!-- Top Order Info -->
        <div class="flex flex-wrap items-center justify-between pb-3 border-b border-[#F0E4E2] gap-3">
          <div>
            <span class="block text-[11px] font-medium tracking-wide uppercase text-[#726161]">Order Number</span>
            <span class="font-mono text-sm font-semibold text-[#292323]">{{ order.order_number }}</span>
          </div>
          <div>
            <span class="block text-[11px] font-medium tracking-wide uppercase text-[#726161]">Placed On</span>
            <span class="text-sm font-medium text-[#292323] tabular-nums">{{ new Date(order.created_at).toLocaleDateString() }}</span>
          </div>
          <div>
            <span class="block text-[11px] font-medium tracking-wide uppercase text-[#726161]">Payment</span>
            <span class="text-sm font-medium text-[#292323] uppercase">{{ order.payment_method }} • {{ order.payment_status }}</span>
          </div>
          <div>
            <span class="block text-[11px] font-medium tracking-wide uppercase text-[#726161]">Status</span>
            <span
              class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium capitalize"
              :class="{
                'bg-[#FBF3E4] text-[#C98722]': order.order_status === 'pending',
                'bg-[#EEF5F8] text-[#4E7D96]': order.order_status === 'processing',
                'bg-[#EEF5F8] text-[#4E7D96]': order.order_status === 'shipped',
                'bg-[#EAF6F1] text-[#26966F]': order.order_status === 'delivered',
                'bg-[#FCEEEE] text-[#DC5656]': order.order_status === 'cancelled',
              }"
            >
              {{ order.order_status }}
            </span>
          </div>
        </div>

        <!-- Items in this Order -->
        <div class="space-y-3">
          <div
            v-for="item in order.items"
            :key="item.id"
            class="flex items-center gap-3 text-sm"
          >
            <div class="w-12 h-12 rounded-lg bg-[#F9F2F0] p-1 flex items-center justify-center border border-[#F0E4E2] shrink-0">
              <img :src="item.product_image || '/storage/def.png'" class="max-h-full max-w-full object-contain rounded" />
            </div>
            <div class="flex-1 min-w-0">
              <p class="font-medium text-[#292323] truncate">{{ item.product_name }}</p>
              <p class="text-[#726161] text-xs tabular-nums">Qty: {{ item.quantity }} • ₹{{ Number(item.price).toFixed(2) }}</p>
            </div>
            <span class="font-semibold text-[#292323] tabular-nums shrink-0">₹{{ Number(item.subtotal).toFixed(2) }}</span>
          </div>
        </div>

        <!-- Total & Cancellation Option -->
        <div class="pt-3 border-t border-[#F0E4E2] flex items-center justify-between gap-3">
          <p class="text-xs text-[#726161]">
            Order Total:
            <span class="font-semibold text-[#292323] text-sm tabular-nums">₹{{ Number(order.total_amount).toFixed(2) }}</span>
          </p>

          <button
            v-if="['pending', 'processing'].includes(order.order_status)"
            @click="cancelOrder(order.id)"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-[#DC5656] hover:bg-[#FCEEEE] transition-colors cursor-pointer"
          >
            Cancel Order
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Package } from 'lucide-vue-next';
import orderService from '@/services/orderService';
import { useToastStore } from '@/stores/toastStore';

const toast = useToastStore();
const orders = ref([]);
const loading = ref(true);

const loadOrders = async () => {
  loading.value = true;
  try {
    const res = await orderService.getOrders();
    if (res.success && res.data) {
      orders.value = res.data.data || [];
    }
  } catch (err) {
    console.error(err);
  } finally {
    loading.value = false;
  }
};

const cancelOrder = async (id) => {
  if (!confirm('Are you sure you want to cancel this order?')) return;
  try {
    const res = await orderService.cancelOrder(id, 'Customer requested cancellation via portal');
    if (res.success) {
      toast.success(res.message);
      loadOrders();
    }
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not cancel order.');
  }
};

onMounted(() => {
  loadOrders();
});
</script>
