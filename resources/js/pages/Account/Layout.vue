<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-foreground">
        My SafeCell Account
      </h1>
      <p class="text-xs sm:text-sm text-muted-foreground mt-1">
        Welcome back, <span class="font-bold text-foreground">{{ authStore.user?.name }}</span>
      </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      <!-- Account Side Navigation -->
      <aside class="lg:col-span-3 bg-card rounded-xl p-6 border border-border shadow-sm space-y-2 text-xs font-semibold">
        <router-link
          to="/account/orders"
          class="flex items-center space-x-3 px-4 py-3 rounded-lg transition"
          :class="$route.path.includes('/orders') ? 'bg-primary text-primary-foreground' : 'text-foreground hover:bg-muted'"
        >
          <span>📦</span>
          <span>My Orders</span>
        </router-link>

        <router-link
          to="/account/addresses"
          class="flex items-center space-x-3 px-4 py-3 rounded-lg transition"
          :class="$route.path.includes('/addresses') ? 'bg-primary text-primary-foreground' : 'text-foreground hover:bg-muted'"
        >
          <span>📍</span>
          <span>Delivery Addresses</span>
        </router-link>

        <router-link
          to="/account/profile"
          class="flex items-center space-x-3 px-4 py-3 rounded-lg transition"
          :class="$route.path.includes('/profile') ? 'bg-primary text-primary-foreground' : 'text-foreground hover:bg-muted'"
        >
          <span>👤</span>
          <span>Profile Settings</span>
        </router-link>

        <router-link
          to="/wishlist"
          class="flex items-center space-x-3 px-4 py-3 rounded-lg transition text-foreground hover:bg-muted"
        >
          <span>♡</span>
          <span>My Wishlist ({{ wishlistStore.count }})</span>
        </router-link>

        <div class="pt-4 border-t border-border">
          <button
            @click="handleLogout"
            class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-danger hover:bg-danger-bg transition"
          >
            <span>⏻</span>
            <span>Sign Out</span>
          </button>
        </div>
      </aside>

      <!-- Account Subpage View -->
      <main class="lg:col-span-9 bg-card rounded-xl p-6 sm:p-8 border border-border shadow-sm">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/authStore';
import { useWishlistStore } from '@/stores/wishlistStore';

const router = useRouter();
const authStore = useAuthStore();
const wishlistStore = useWishlistStore();

const handleLogout = async () => {
  await authStore.logout();
  router.push('/login');
};
</script>
