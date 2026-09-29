<template>
  <div>
    <h2 class="font-serif text-xl font-bold text-stone-900 mb-6">
      Order History
    </h2>

    <div v-if="loading" class="text-center py-16 text-stone-500 text-xs">
      Loading your skincare orders...
    </div>

    <div v-else-if="orders.length === 0" class="text-center py-16">
      <div class="w-16 h-16 rounded-full bg-stone-100 flex items-center justify-center mx-auto text-2xl text-stone-400 mb-3">
        📦
      </div>
      <h3 class="font-serif text-base font-bold text-stone-900">No orders placed yet</h3>
      <p class="text-xs text-stone-500 mt-1">When you place an order, its real-time shipping progress will appear here.</p>
      <router-link to="/shop" class="mt-4 inline-block px-6 py-2.5 rounded-full bg-stone-900 text-white text-xs font-semibold">
        Explore Formulations
      </router-link>
    </div>

    <div v-else class="space-y-6">
      <div
        v-for="order in orders"
        :key="order.id"
        class="border border-stone-200 rounded-2xl p-5 space-y-4"
      >
        <!-- Top Order Info -->
        <div class="flex flex-wrap items-center justify-between pb-3 border-b border-stone-100 gap-2 text-xs">
          <div>
            <span class="text-stone-400 block text-[11px]">Order Number</span>
            <span class="font-mono font-bold text-stone-900">{{ order.order_number }}</span>
          </div>
          <div>
            <span class="text-stone-400 block text-[11px]">Placed On</span>
            <span class="font-medium text-stone-700">{{ new Date(order.created_at).toLocaleDateString() }}</span>
          </div>
          <div>
            <span class="text-stone-400 block text-[11px]">Payment</span>
            <span class="uppercase font-semibold text-stone-800">{{ order.payment_method }} • {{ order.payment_status }}</span>
          </div>
          <div>
            <span class="text-stone-400 block text-[11px]">Status</span>
            <span
              class="px-2.5 py-0.5 rounded-full font-bold text-[10px] uppercase"
              :class="{
                'bg-amber-100 text-amber-800': order.order_status === 'pending',
                'bg-blue-100 text-blue-800': order.order_status === 'processing',
                'bg-purple-100 text-purple-800': order.order_status === 'shipped',
                'bg-emerald-100 text-emerald-800': order.order_status === 'delivered',
                'bg-rose-100 text-rose-800': order.order_status === 'cancelled',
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
            class="flex items-center space-x-3 text-xs"
          >
            <div class="w-12 h-12 rounded-lg bg-[#FAF7F2] p-1 flex items-center justify-center border border-stone-100 flex-shrink-0">
              <img :src="item.product_image || '/storage/def.png'" class="max-h-full max-w-full object-contain" />
            </div>
            <div class="flex-1 min-w-0">
              <p class="font-serif font-semibold text-stone-900 truncate">{{ item.product_name }}</p>
              <p class="text-stone-500 text-[11px]">Qty: {{ item.quantity }} • ₹{{ Number(item.price).toFixed(2) }}</p>
            </div>
            <span class="font-bold text-stone-900">₹{{ Number(item.subtotal).toFixed(2) }}</span>
          </div>
        </div>

        <!-- Total & Cancellation Option -->
        <div class="pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
          <div>
            <span class="text-stone-500">Order Total: </span>
            <span class="font-bold text-stone-900 text-sm">₹{{ Number(order.total_amount).toFixed(2) }}</span>
          </div>

          <button
            v-if="['pending', 'processing'].includes(order.order_status)"
            @click="cancelOrder(order.id)"
            class="text-rose-600 hover:text-rose-800 font-semibold underline text-xs"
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
