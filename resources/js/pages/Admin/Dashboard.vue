<template>
  <div class="space-y-8">
    <div>
      <h1 class="text-2xl sm:text-3xl font-bold text-foreground">
        Executive Commerce Dashboard
      </h1>
      <p class="text-xs text-muted-foreground mt-1">Live metrics across safeCell sales, orders, and skincare inventory.</p>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="text-center py-20 text-xs text-muted-foreground">
      Loading metrics from SafeCell database...
    </div>

    <div v-else-if="dashboard" class="space-y-8">
      <!-- 6 Metrics Cards Grid -->
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        
        <div class="bg-card p-5 rounded-xl border border-border shadow-sm">
          <span class="text-xs text-muted-foreground font-semibold block uppercase tracking-wider">Revenue</span>
          <p class="text-xl sm:text-2xl font-bold text-foreground mt-1">{{ dashboard.stats.formatted_total_revenue }}</p>
          <span class="text-[10px] text-positive font-bold">Total Sales</span>
        </div>

        <div class="bg-card p-5 rounded-xl border border-border shadow-sm">
          <span class="text-xs text-muted-foreground font-semibold block uppercase tracking-wider">Total Orders</span>
          <p class="text-xl sm:text-2xl font-bold text-foreground mt-1">{{ dashboard.stats.total_orders }}</p>
          <span class="text-[10px] text-muted-foreground">All time</span>
        </div>

        <div class="bg-card p-5 rounded-xl border border-border shadow-sm">
          <span class="text-xs text-muted-foreground font-semibold block uppercase tracking-wider">Pending Orders</span>
          <p class="text-xl sm:text-2xl font-bold text-warning mt-1">{{ dashboard.stats.pending_orders }}</p>
          <span class="text-[10px] text-warning font-bold">Needs dispatch</span>
        </div>

        <div class="bg-card p-5 rounded-xl border border-border shadow-sm">
          <span class="text-xs text-muted-foreground font-semibold block uppercase tracking-wider">Formulas</span>
          <p class="text-xl sm:text-2xl font-bold text-foreground mt-1">{{ dashboard.stats.total_products }}</p>
          <span class="text-[10px] text-muted-foreground">In catalog</span>
        </div>

        <div class="bg-card p-5 rounded-xl border border-border shadow-sm">
          <span class="text-xs text-muted-foreground font-semibold block uppercase tracking-wider">Customers</span>
          <p class="text-xl sm:text-2xl font-bold text-foreground mt-1">{{ dashboard.stats.total_customers }}</p>
          <span class="text-[10px] text-muted-foreground">Registered users</span>
        </div>

        <div class="bg-card p-5 rounded-xl border border-border shadow-sm">
          <span class="text-xs text-muted-foreground font-semibold block uppercase tracking-wider">Low Stock</span>
          <p class="text-xl sm:text-2xl font-bold text-danger mt-1">{{ dashboard.stats.low_stock_products }}</p>
          <span class="text-[10px] text-danger font-bold">Alert &le; 10 units</span>
        </div>
      </div>

      <!-- Recent Orders & Top Products Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Recent Orders (7 cols) -->
        <div class="lg:col-span-7 bg-card rounded-xl p-6 border border-border shadow-sm space-y-4">
          <div class="flex items-center justify-between border-b border-border pb-3">
            <h3 class="text-base font-bold text-foreground">Recent Customer Orders</h3>
            <router-link to="/admin/orders" class="text-xs font-bold text-primary hover:text-primary/80 underline">
              View All Orders →
            </router-link>
          </div>

          <div v-if="dashboard.recent_orders.length === 0" class="text-center py-8 text-xs text-muted-foreground">
            No recent orders.
          </div>

          <div v-else class="overflow-x-auto">
            <table class="w-full text-left text-xs">
              <thead>
                <tr class="text-muted-foreground border-b border-border uppercase tracking-wider text-[10px]">
                  <th class="py-2.5">Order</th>
                  <th class="py-2.5">Customer</th>
                  <th class="py-2.5">Amount</th>
                  <th class="py-2.5">Payment</th>
                  <th class="py-2.5">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-border">
                <tr v-for="order in dashboard.recent_orders" :key="order.id" class="hover:bg-muted">
                  <td class="py-3 font-mono font-bold text-foreground">{{ order.order_number }}</td>
                  <td class="py-3">{{ order.user?.name || 'Guest' }}</td>
                  <td class="py-3 font-bold">₹{{ Number(order.total_amount).toFixed(2) }}</td>
                  <td class="py-3 uppercase text-[11px]">{{ order.payment_method }}</td>
                  <td class="py-3">
                    <span
                      class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase"
                      :class="{
                        'bg-warning-bg text-warning': order.order_status === 'pending',
                        'bg-info-bg text-info': order.order_status === 'processing',
                        'bg-violet-bg text-violet': order.order_status === 'shipped',
                        'bg-positive-bg text-positive': order.order_status === 'delivered',
                        'bg-danger-bg text-danger': order.order_status === 'cancelled',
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
        <div class="lg:col-span-5 bg-card rounded-xl p-6 border border-border shadow-sm space-y-4">
          <div class="flex items-center justify-between border-b border-border pb-3">
            <h3 class="text-base font-bold text-foreground">Top Rated Formulations</h3>
            <router-link to="/admin/products" class="text-xs font-bold text-primary hover:text-primary/80 underline">
              Manage Products →
            </router-link>
          </div>

          <div class="space-y-3">
            <div
              v-for="prod in dashboard.top_products"
              :key="prod.id"
              class="flex items-center space-x-3 text-xs p-2 rounded-lg hover:bg-muted transition"
            >
              <div class="w-12 h-12 rounded-lg bg-muted p-1 flex items-center justify-center flex-shrink-0 border border-border">
                <img :src="prod.thumbnail || '/storage/def.png'" class="max-h-full max-w-full object-contain" />
              </div>
              <div class="flex-1 min-w-0">
                <p class="font-semibold text-foreground truncate">{{ prod.name }}</p>
                <p class="text-muted-foreground text-[11px]">Stock: {{ prod.stock }} units • ₹{{ Number(prod.price).toFixed(2) }}</p>
              </div>
              <div class="text-right">
                <span class="text-warning font-bold">★ {{ Number(prod.rating).toFixed(1) }}</span>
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
