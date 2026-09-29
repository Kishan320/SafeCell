<template>
  <div class="space-y-8">
    <div>
      <h1 class="font-serif text-2xl sm:text-3xl font-bold text-stone-900">
        Executive Commerce Dashboard
      </h1>
      <p class="text-xs text-stone-500 mt-1">Live metrics across safeCell sales, orders, and skincare inventory.</p>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="text-center py-20 text-xs text-stone-500">
      Loading metrics from SafeCell database...
    </div>

    <div v-else-if="dashboard" class="space-y-8">
      <!-- 6 Metrics Cards Grid -->
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-xs">
          <span class="text-xs text-stone-400 font-semibold block uppercase tracking-wider">Revenue</span>
          <p class="font-serif text-xl sm:text-2xl font-bold text-stone-900 mt-1">{{ dashboard.stats.formatted_total_revenue }}</p>
          <span class="text-[10px] text-emerald-600 font-bold">Total Sales</span>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-xs">
          <span class="text-xs text-stone-400 font-semibold block uppercase tracking-wider">Total Orders</span>
          <p class="font-serif text-xl sm:text-2xl font-bold text-stone-900 mt-1">{{ dashboard.stats.total_orders }}</p>
          <span class="text-[10px] text-stone-500">All time</span>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-xs">
          <span class="text-xs text-stone-400 font-semibold block uppercase tracking-wider">Pending Orders</span>
          <p class="font-serif text-xl sm:text-2xl font-bold text-amber-600 mt-1">{{ dashboard.stats.pending_orders }}</p>
          <span class="text-[10px] text-amber-700 font-bold">Needs dispatch</span>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-xs">
          <span class="text-xs text-stone-400 font-semibold block uppercase tracking-wider">Formulas</span>
          <p class="font-serif text-xl sm:text-2xl font-bold text-stone-900 mt-1">{{ dashboard.stats.total_products }}</p>
          <span class="text-[10px] text-stone-500">In catalog</span>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-xs">
          <span class="text-xs text-stone-400 font-semibold block uppercase tracking-wider">Customers</span>
          <p class="font-serif text-xl sm:text-2xl font-bold text-stone-900 mt-1">{{ dashboard.stats.total_customers }}</p>
          <span class="text-[10px] text-stone-500">Registered users</span>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-xs">
          <span class="text-xs text-stone-400 font-semibold block uppercase tracking-wider">Low Stock</span>
          <p class="font-serif text-xl sm:text-2xl font-bold text-rose-600 mt-1">{{ dashboard.stats.low_stock_products }}</p>
          <span class="text-[10px] text-rose-600 font-bold">Alert &le; 10 units</span>
        </div>
      </div>

      <!-- Recent Orders & Top Products Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Recent Orders (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 border border-stone-200 shadow-xs space-y-4">
          <div class="flex items-center justify-between border-b border-stone-100 pb-3">
            <h3 class="font-serif text-base font-bold text-stone-900">Recent Customer Orders</h3>
            <router-link to="/admin/orders" class="text-xs font-bold text-stone-600 hover:text-black underline">
              View All Orders →
            </router-link>
          </div>

          <div v-if="dashboard.recent_orders.length === 0" class="text-center py-8 text-xs text-stone-400">
            No recent orders.
          </div>

          <div v-else class="overflow-x-auto">
            <table class="w-full text-left text-xs">
              <thead>
                <tr class="text-stone-400 border-b border-stone-100 uppercase tracking-wider text-[10px]">
                  <th class="py-2.5">Order</th>
                  <th class="py-2.5">Customer</th>
                  <th class="py-2.5">Amount</th>
                  <th class="py-2.5">Payment</th>
                  <th class="py-2.5">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-stone-100">
                <tr v-for="order in dashboard.recent_orders" :key="order.id" class="hover:bg-stone-50">
                  <td class="py-3 font-mono font-bold text-stone-900">{{ order.order_number }}</td>
                  <td class="py-3">{{ order.user?.name || 'Guest' }}</td>
                  <td class="py-3 font-bold">₹{{ Number(order.total_amount).toFixed(2) }}</td>
                  <td class="py-3 uppercase text-[11px]">{{ order.payment_method }}</td>
                  <td class="py-3">
                    <span
                      class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase"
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
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Top Formulas (5 cols) -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-stone-200 shadow-xs space-y-4">
          <div class="flex items-center justify-between border-b border-stone-100 pb-3">
            <h3 class="font-serif text-base font-bold text-stone-900">Top Rated Formulations</h3>
            <router-link to="/admin/products" class="text-xs font-bold text-stone-600 hover:text-black underline">
              Manage Products →
            </router-link>
          </div>

          <div class="space-y-3">
            <div
              v-for="prod in dashboard.top_products"
              :key="prod.id"
              class="flex items-center space-x-3 text-xs p-2 rounded-xl hover:bg-stone-50 transition"
            >
              <div class="w-12 h-12 rounded-lg bg-[#FAF7F2] p-1 flex items-center justify-center flex-shrink-0 border border-stone-100">
                <img :src="prod.thumbnail || '/storage/def.png'" class="max-h-full max-w-full object-contain" />
              </div>
              <div class="flex-1 min-w-0">
                <p class="font-serif font-semibold text-stone-900 truncate">{{ prod.name }}</p>
                <p class="text-stone-400 text-[11px]">Stock: {{ prod.stock }} units • ₹{{ Number(prod.price).toFixed(2) }}</p>
              </div>
              <div class="text-right">
                <span class="text-amber-500 font-bold">★ {{ Number(prod.rating).toFixed(1) }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import adminService from '@/services/adminService';

const dashboard = ref(null);
const loading = ref(true);

onMounted(async () => {
  try {
    const res = await adminService.getDashboard();
    if (res.success && res.data) {
      dashboard.value = res.data;
    }
  } catch (err) {
    console.error('Failed to load dashboard data:', err);
  } finally {
    loading.value = false;
  }
});
</script>
