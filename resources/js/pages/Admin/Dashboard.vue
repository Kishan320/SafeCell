<template>
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
      <div>
        <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] leading-tight">
          Executive Commerce Dashboard
        </h1>
        <p class="text-sm text-[#726161] mt-1">Live metrics across SafeCell sales, orders, and skincare inventory.</p>
      </div>
      <div class="flex flex-wrap items-center gap-2.5 shrink-0">
        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#EAF6F1] text-[#26966F] text-[11px] font-medium">
          <span class="w-1.5 h-1.5 rounded-full bg-[#26966F] animate-pulse"></span>
          Live Data
        </span>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="space-y-6">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <div v-for="n in 6" :key="'stat' + n" class="bg-white p-5 rounded-xl border border-[#F0E4E2] space-y-3">
          <div class="flex items-center justify-between">
            <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-16"></div>
            <div class="skeleton-wave h-9 w-9 rounded-lg bg-[#F5E8E6]"></div>
          </div>
          <div class="skeleton-wave h-6 rounded bg-[#F5E8E6] w-20"></div>
          <div class="skeleton-wave h-2 rounded bg-[#F5E8E6] w-14"></div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-xl p-6 border border-[#F0E4E2]">
          <div class="skeleton-wave h-64 rounded-lg bg-[#F5E8E6]"></div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-xl p-6 border border-[#F0E4E2] space-y-4">
          <div class="flex items-center justify-between border-b border-[#F0E4E2] pb-3">
            <div class="skeleton-wave h-4 rounded bg-[#F5E8E6] w-36"></div>
            <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-24"></div>
          </div>
          <div class="space-y-3">
            <div v-for="n in 4" :key="'order' + n" class="flex items-center gap-4">
              <div class="skeleton-wave h-12 w-12 rounded-lg bg-[#F5E8E6] shrink-0"></div>
              <div class="flex-1 space-y-2">
                <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-3/4"></div>
                <div class="skeleton-wave h-2 rounded bg-[#F5E8E6] w-1/2"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-else-if="dashboard" class="space-y-6">
      <!-- 6 Metrics Cards Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 items-stretch">

        <div class="bg-white p-5 rounded-xl border border-[#F0E4E2] flex flex-col justify-between gap-3 transition-colors hover:border-[#E2CBC7]">
          <div class="flex items-start justify-between gap-3">
            <span class="text-xs font-medium text-[#726161]">Revenue</span>
            <span class="w-9 h-9 rounded-lg bg-[#FDF5F3] text-[#C77D87] flex items-center justify-center shrink-0">
              <IndianRupee class="w-4 h-4" />
            </span>
          </div>
          <div>
            <p class="text-2xl font-semibold text-[#292323] tabular-nums tracking-tight">{{ dashboard.stats.formatted_total_revenue }}</p>
            <span class="text-xs font-medium text-[#26966F] mt-1.5 block">Total Sales</span>
          </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-[#F0E4E2] flex flex-col justify-between gap-3 transition-colors hover:border-[#E2CBC7]">
          <div class="flex items-start justify-between gap-3">
            <span class="text-xs font-medium text-[#726161]">Total Orders</span>
            <span class="w-9 h-9 rounded-lg bg-[#FDF5F3] text-[#C77D87] flex items-center justify-center shrink-0">
              <ShoppingBag class="w-4 h-4" />
            </span>
          </div>
          <div>
            <p class="text-2xl font-semibold text-[#292323] tabular-nums tracking-tight">{{ dashboard.stats.total_orders }}</p>
            <span class="text-xs text-[#726161] mt-1.5 block">All time</span>
          </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-[#F0E4E2] flex flex-col justify-between gap-3 transition-colors hover:border-[#E2CBC7]">
          <div class="flex items-start justify-between gap-3">
            <span class="text-xs font-medium text-[#726161]">Pending Orders</span>
            <span class="w-9 h-9 rounded-lg bg-[#FBF3E4] text-[#C98722] flex items-center justify-center shrink-0">
              <Clock3 class="w-4 h-4" />
            </span>
          </div>
          <div>
            <p class="text-2xl font-semibold text-[#C98722] tabular-nums tracking-tight">{{ dashboard.stats.pending_orders }}</p>
            <span class="text-xs font-medium text-[#C98722] mt-1.5 block">Needs dispatch</span>
          </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-[#F0E4E2] flex flex-col justify-between gap-3 transition-colors hover:border-[#E2CBC7]">
          <div class="flex items-start justify-between gap-3">
            <span class="text-xs font-medium text-[#726161]">Formulas</span>
            <span class="w-9 h-9 rounded-lg bg-[#FDF5F3] text-[#C77D87] flex items-center justify-center shrink-0">
              <Package class="w-4 h-4" />
            </span>
          </div>
          <div>
            <p class="text-2xl font-semibold text-[#292323] tabular-nums tracking-tight">{{ dashboard.stats.total_products }}</p>
            <span class="text-xs text-[#726161] mt-1.5 block">In catalog</span>
          </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-[#F0E4E2] flex flex-col justify-between gap-3 transition-colors hover:border-[#E2CBC7]">
          <div class="flex items-start justify-between gap-3">
            <span class="text-xs font-medium text-[#726161]">Customers</span>
            <span class="w-9 h-9 rounded-lg bg-[#EAF6F1] text-[#26966F] flex items-center justify-center shrink-0">
              <Users class="w-4 h-4" />
            </span>
          </div>
          <div>
            <p class="text-2xl font-semibold text-[#292323] tabular-nums tracking-tight">{{ dashboard.stats.total_customers }}</p>
            <span class="text-xs text-[#726161] mt-1.5 block">Registered users</span>
          </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-[#F0E4E2] flex flex-col justify-between gap-3 transition-colors hover:border-[#E2CBC7]">
          <div class="flex items-start justify-between gap-3">
            <span class="text-xs font-medium text-[#726161]">Low Stock</span>
            <span class="w-9 h-9 rounded-lg bg-[#FCEEEE] text-[#DC5656] flex items-center justify-center shrink-0">
              <AlertTriangle class="w-4 h-4" />
            </span>
          </div>
          <div>
            <p class="text-2xl font-semibold text-[#DC5656] tabular-nums tracking-tight">{{ dashboard.stats.low_stock_products }}</p>
            <span class="text-xs font-medium text-[#DC5656] mt-1.5 block">Alert &le; 10 units</span>
          </div>
        </div>
      </div>

      <!-- Recent Orders & Top Products Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Recent Orders (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-xl p-5 border border-[#F0E4E2] space-y-4">
          <div class="flex items-center justify-between gap-3">
            <div>
              <h3 class="font-serif text-xl font-semibold text-[#292323]">Recent Customer Orders</h3>
              <p class="text-xs text-[#726161] mt-0.5">Latest customer checkouts</p>
            </div>
            <router-link to="/admin/orders" class="text-xs font-medium text-[#9F5560] hover:underline shrink-0">
              View All Orders →
            </router-link>
          </div>

          <div v-if="dashboard.recent_orders.length === 0" class="py-8 text-center text-sm text-[#726161]">
            No recent orders.
          </div>

          <div v-else class="overflow-x-auto">
            <table class="w-full text-left text-sm">
              <thead>
                <tr class="border-b border-[#F0E4E2] text-[11px] font-medium tracking-wide uppercase text-[#726161]">
                  <th class="py-2.5 pr-4">Order</th>
                  <th class="py-2.5 px-4">Customer</th>
                  <th class="py-2.5 px-4 text-right">Amount</th>
                  <th class="py-2.5 px-4 whitespace-nowrap">Payment</th>
                  <th class="py-2.5 pl-4 text-right">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-[#F6ECEA]">
                <tr v-for="order in dashboard.recent_orders" :key="order.id" class="hover:bg-[#FDF9F8] transition-colors">
                  <td class="py-3 pr-4 font-mono text-xs font-semibold text-[#292323] whitespace-nowrap">{{ order.order_number }}</td>
                  <td class="py-3 px-4 text-[#292323] whitespace-nowrap">{{ order.user?.name || 'Guest' }}</td>
                  <td class="py-3 px-4 font-semibold text-[#292323] tabular-nums text-right whitespace-nowrap">₹{{ Number(order.total_amount).toFixed(2) }}</td>
                  <td class="py-3 px-4">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#F9F2F0] text-[#726161] text-[11px] font-medium uppercase whitespace-nowrap">{{ order.payment_method }}</span>
                  </td>
                  <td class="py-3 pl-4 text-right">
                    <span
                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium capitalize whitespace-nowrap"
                      :class="{
                        'bg-[#FBF3E4] text-[#C98722]': order.order_status === 'pending',
                        'bg-[#EEF5F8] text-[#4E7D96]': order.order_status === 'processing',
                        'bg-[#FDF5F3] text-[#AD626D]': order.order_status === 'shipped',
                        'bg-[#EAF6F1] text-[#26966F]': order.order_status === 'delivered',
                        'bg-[#FCEEEE] text-[#DC5656]': order.order_status === 'cancelled',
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
        <div class="lg:col-span-5 bg-white rounded-xl p-5 border border-[#F0E4E2] space-y-4">
          <div class="flex items-center justify-between gap-3">
            <div>
              <h3 class="font-serif text-xl font-semibold text-[#292323]">Top Rated Formulations</h3>
              <p class="text-xs text-[#726161] mt-0.5">Highest customer-rated formulas</p>
            </div>
            <router-link to="/admin/products" class="text-xs font-medium text-[#9F5560] hover:underline shrink-0">
              Manage Products →
            </router-link>
          </div>

          <div class="divide-y divide-[#F6ECEA]">
            <div
              v-for="prod in dashboard.top_products"
              :key="prod.id"
              class="py-3 flex items-center gap-3"
            >
              <div class="w-11 h-11 rounded-lg bg-[#F9F2F0] p-1 flex items-center justify-center shrink-0 border border-[#F0E4E2]">
                <img :src="prod.thumbnail || '/storage/def.png'" class="max-h-full max-w-full object-contain rounded" />
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-[#292323] truncate">{{ prod.name }}</p>
                <p class="text-xs text-[#726161] tabular-nums">Stock: {{ prod.stock }} units • ₹{{ Number(prod.price).toFixed(2) }}</p>
              </div>
              <div class="text-right shrink-0">
                <span class="text-xs font-semibold text-[#C98722] tabular-nums">★ {{ Number(prod.rating).toFixed(1) }}</span>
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
import { IndianRupee, ShoppingBag, Clock3, Package, Users, AlertTriangle } from 'lucide-vue-next';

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
