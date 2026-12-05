<template>
  <div class="min-h-screen bg-[#FFF9F7]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
      <!-- Serif greeting header -->
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
          <p class="text-[11px] font-medium tracking-wide uppercase text-[#726161] mb-1.5">
            My SafeCell Account
          </p>
          <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323]">
            Welcome back, <span class="text-[#AD626D]">{{ authStore.user?.name }}</span>
          </h1>
          <p class="text-sm text-[#726161] mt-1">
            Manage your orders, delivery addresses and profile settings.
          </p>
        </div>
      </div>

      <!-- Horizontal tab-pill navigation -->
      <nav class="flex flex-wrap items-center gap-2 mb-8 border-b border-[#F0E4E2] pb-5">
        <router-link
          to="/account/orders"
          class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium border transition-colors cursor-pointer"
          :class="$route.path.includes('/orders') ? 'bg-[#292323] text-white border-[#292323]' : 'bg-white text-[#5C4E4E] border-[#E6D6D3] hover:border-[#C77D87] hover:text-[#292323]'"
        >
          <Package class="w-4 h-4" />
          My Orders
        </router-link>

        <router-link
          to="/account/addresses"
          class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium border transition-colors cursor-pointer"
          :class="$route.path.includes('/addresses') ? 'bg-[#292323] text-white border-[#292323]' : 'bg-white text-[#5C4E4E] border-[#E6D6D3] hover:border-[#C77D87] hover:text-[#292323]'"
        >
          <MapPin class="w-4 h-4" />
          Delivery Addresses
        </router-link>

        <router-link
          to="/account/profile"
          class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium border transition-colors cursor-pointer"
          :class="$route.path.includes('/profile') ? 'bg-[#292323] text-white border-[#292323]' : 'bg-white text-[#5C4E4E] border-[#E6D6D3] hover:border-[#C77D87] hover:text-[#292323]'"
        >
          <User class="w-4 h-4" />
          Profile Settings
        </router-link>

        <router-link
          to="/wishlist"
          class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium border transition-colors cursor-pointer"
          :class="$route.path.includes('/wishlist') ? 'bg-[#292323] text-white border-[#292323]' : 'bg-white text-[#5C4E4E] border-[#E6D6D3] hover:border-[#C77D87] hover:text-[#292323]'"
        >
          <Heart class="w-4 h-4" />
          My Wishlist ({{ wishlistStore.count }})
        </router-link>

        <button
          type="button"
          @click="handleLogout"
          class="ml-auto inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium text-[#DC5656] border border-transparent hover:bg-[#FCEEEE] hover:border-[#F5CCCC] transition-colors cursor-pointer"
        >
          <LogOut class="w-4 h-4" />
          Sign Out
        </button>
      </nav>

      <!-- Account Subpage View -->
      <main class="min-w-0">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router';
import { Package, MapPin, User, Heart, LogOut } from 'lucide-vue-next';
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
