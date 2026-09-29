<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
      <h1 class="font-serif text-3xl font-semibold text-stone-900">
        My SafeCell Account
      </h1>
      <p class="text-xs sm:text-sm text-stone-500 mt-1">
        Welcome back, <span class="font-bold text-stone-900">{{ authStore.user?.name }}</span>
      </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      <!-- Account Side Navigation -->
      <aside class="lg:col-span-3 bg-white rounded-3xl p-6 border border-stone-200 shadow-xs space-y-2 text-xs font-semibold">
        <router-link
          to="/account/orders"
          class="flex items-center space-x-3 px-4 py-3 rounded-2xl transition"
          :class="$route.path.includes('/orders') ? 'bg-stone-900 text-white' : 'text-stone-700 hover:bg-[#FAF7F2]'"
        >
          <span>📦</span>
          <span>My Orders</span>
        </router-link>

        <router-link
          to="/account/addresses"
          class="flex items-center space-x-3 px-4 py-3 rounded-2xl transition"
          :class="$route.path.includes('/addresses') ? 'bg-stone-900 text-white' : 'text-stone-700 hover:bg-[#FAF7F2]'"
        >
          <span>📍</span>
          <span>Delivery Addresses</span>
        </router-link>

        <router-link
          to="/account/profile"
          class="flex items-center space-x-3 px-4 py-3 rounded-2xl transition"
          :class="$route.path.includes('/profile') ? 'bg-stone-900 text-white' : 'text-stone-700 hover:bg-[#FAF7F2]'"
        >
          <span>👤</span>
          <span>Profile Settings</span>
        </router-link>

        <router-link
          to="/wishlist"
          class="flex items-center space-x-3 px-4 py-3 rounded-2xl transition text-stone-700 hover:bg-[#FAF7F2]"
        >
          <span>♡</span>
          <span>My Wishlist ({{ wishlistStore.count }})</span>
        </router-link>

        <div class="pt-4 border-t border-stone-100">
          <button
            @click="handleLogout"
            class="w-full flex items-center space-x-3 px-4 py-3 rounded-2xl text-rose-600 hover:bg-rose-50 transition"
          >
            <span>⏻</span>
            <span>Sign Out</span>
          </button>
        </div>
      </aside>

      <!-- Account Subpage View -->
      <main class="lg:col-span-9 bg-white rounded-3xl p-6 sm:p-8 border border-stone-200 shadow-xs">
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
