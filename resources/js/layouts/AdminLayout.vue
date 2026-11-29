<template>
  <div class="min-h-screen flex bg-background text-foreground font-sans">
    <!-- Admin Sidebar -->
    <aside class="w-64 bg-card text-foreground flex-shrink-0 flex flex-col justify-between hidden md:flex border-r border-border">
      <div>
        <!-- Logo -->
        <div class="p-6 border-b border-border flex items-center justify-between">
          <router-link to="/admin" class="flex items-center space-x-2.5">
            <span class="w-8 h-8 rounded-full bg-primary text-primary-foreground flex items-center justify-center font-bold text-sm">
              S
            </span>
            <div class="flex flex-col">
              <span class="font-bold tracking-wider text-base text-foreground">SAFE<span class="text-primary">CELL</span></span>
              <span class="text-[9px] uppercase tracking-widest text-muted-foreground -mt-1 font-bold">Admin Console</span>
            </div>
          </router-link>
        </div>

        <!-- Navigation Links -->
        <nav class="p-4 space-y-1 text-xs font-semibold">
          <router-link
            to="/admin"
            class="flex items-center space-x-3 px-3.5 py-2.5 rounded-lg transition"
            :class="$route.path === '/admin' ? 'nav-item-active' : 'nav-item-hover text-muted-foreground'"
          >
            <span>📊</span>
            <span>Dashboard</span>
          </router-link>

          <router-link
            to="/admin/products"
            class="flex items-center space-x-3 px-3.5 py-2.5 rounded-lg transition"
            :class="$route.path.includes('/admin/products') ? 'nav-item-active' : 'nav-item-hover text-muted-foreground'"
          >
            <span>🧴</span>
            <span>Products</span>
          </router-link>

          <router-link
            to="/admin/categories"
            class="flex items-center space-x-3 px-3.5 py-2.5 rounded-lg transition"
            :class="$route.path.includes('/admin/categories') ? 'nav-item-active' : 'nav-item-hover text-muted-foreground'"
          >
            <span>📁</span>
            <span>Categories</span>
          </router-link>

          <router-link
            to="/admin/brands"
            class="flex items-center space-x-3 px-3.5 py-2.5 rounded-lg transition"
            :class="$route.path.includes('/admin/brands') ? 'nav-item-active' : 'nav-item-hover text-muted-foreground'"
          >
            <span>🏷</span>
            <span>Brands</span>
          </router-link>

          <router-link
            to="/admin/orders"
            class="flex items-center space-x-3 px-3.5 py-2.5 rounded-lg transition"
            :class="$route.path.includes('/admin/orders') ? 'nav-item-active' : 'nav-item-hover text-muted-foreground'"
          >
            <span>📦</span>
            <span>Orders</span>
          </router-link>

          <router-link
            to="/admin/customers"
            class="flex items-center space-x-3 px-3.5 py-2.5 rounded-lg transition"
            :class="$route.path.includes('/admin/customers') ? 'nav-item-active' : 'nav-item-hover text-muted-foreground'"
          >
            <span>👥</span>
            <span>Customers</span>
          </router-link>

          <router-link
            to="/admin/inventory"
            class="flex items-center space-x-3 px-3.5 py-2.5 rounded-lg transition"
            :class="$route.path.includes('/admin/inventory') ? 'nav-item-active' : 'nav-item-hover text-muted-foreground'"
          >
            <span>📈</span>
            <span>Inventory</span>
          </router-link>

          <router-link
            to="/admin/coupons"
            class="flex items-center space-x-3 px-3.5 py-2.5 rounded-lg transition"
            :class="$route.path.includes('/admin/coupons') ? 'nav-item-active' : 'nav-item-hover text-muted-foreground'"
          >
            <span>🎟</span>
            <span>Coupons</span>
          </router-link>

          <router-link
            to="/admin/banners"
            class="flex items-center space-x-3 px-3.5 py-2.5 rounded-lg transition"
            :class="$route.path.includes('/admin/banners') ? 'nav-item-active' : 'nav-item-hover text-muted-foreground'"
          >
            <span>🖼</span>
            <span>Banners</span>
          </router-link>

          <router-link
            to="/admin/reviews"
            class="flex items-center space-x-3 px-3.5 py-2.5 rounded-lg transition"
            :class="$route.path.includes('/admin/reviews') ? 'nav-item-active' : 'nav-item-hover text-muted-foreground'"
          >
            <span>⭐</span>
            <span>Reviews</span>
          </router-link>

          <router-link
            to="/admin/settings"
            class="flex items-center space-x-3 px-3.5 py-2.5 rounded-lg transition"
            :class="$route.path.includes('/admin/settings') ? 'nav-item-active' : 'nav-item-hover text-muted-foreground'"
          >
            <span>⚙</span>
            <span>Site Settings</span>
          </router-link>
        </nav>
      </div>

      <!-- Bottom Storefront Switcher -->
      <div class="p-4 border-t border-border space-y-2 text-xs">
        <router-link
          to="/"
          class="flex items-center space-x-2 text-muted-foreground hover:text-foreground py-2 px-3 rounded-lg hover:bg-muted transition"
        >
          <span>🌐</span>
          <span>View Public Storefront</span>
        </router-link>
        <button
          @click="handleLogout"
          class="w-full flex items-center space-x-2 text-danger hover:text-danger/80 py-2 px-3 rounded-lg hover:bg-danger-bg transition"
        >
          <span>⏻</span>
          <span>Sign Out</span>
        </button>
      </div>
    </aside>

    <!-- Admin Main Body -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
      <!-- Top Bar -->
      <header class="bg-card border-b border-border h-16 flex items-center justify-between px-6 sticky top-0 z-30 shadow-xs">
        <div class="flex items-center space-x-4">
          <span class="font-bold text-lg text-foreground">
            SafeCell Management Console
          </span>
        </div>

        <div class="flex items-center space-x-4 text-xs font-semibold">
          <router-link to="/" class="text-muted-foreground hover:text-foreground underline">
            Open Storefront ↗
          </router-link>
          <div class="flex items-center space-x-2 bg-muted py-1.5 px-3 rounded-full">
            <span class="w-5 h-5 rounded-full bg-primary text-primary-foreground flex items-center justify-center text-[10px] font-bold">
              A
            </span>
            <span>{{ authStore.user?.name || 'Admin' }}</span>
          </div>
        </div>
      </header>

      <!-- Content Page View -->
      <main class="p-6 md:p-8 flex-1">
        <router-view />
      </main>
    </div>

    <!-- Toast Notification for admin -->
    <ToastNotification />
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/authStore';
import ToastNotification from '@/components/common/ToastNotification.vue';

const router = useRouter();
const authStore = useAuthStore();

const handleLogout = async () => {
  await authStore.logout();
  router.push('/login');
};
</script>
