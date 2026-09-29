<template>
  <header class="sticky top-0 z-40 bg-[#FAF7F2]/95 backdrop-blur-md border-b border-[#F2EAE0] transition">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20">
        
        <!-- Mobile Menu Toggle -->
        <div class="flex items-center lg:hidden">
          <button
            @click="mobileMenuOpen = !mobileMenuOpen"
            class="p-2 text-stone-700 hover:text-stone-900 focus:outline-none"
            aria-label="Toggle Navigation"
          >
            <svg v-if="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg v-else class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- SafeCell Brand Logo -->
        <div class="flex-shrink-0 flex items-center">
          <router-link to="/" class="flex items-center space-x-3 group">
            <span class="w-9 h-9 rounded-full bg-[#EBC8C5] flex items-center justify-center text-[#292929] font-serif font-bold text-lg shadow-sm group-hover:scale-105 transition-transform duration-300">
              S
            </span>
            <div class="flex flex-col">
              <span class="font-serif text-2xl md:text-3xl font-semibold tracking-wider text-[#292929]">
                SAFE<span class="text-[#A7B5A0]">CELL</span>
              </span>
              <span class="text-[9px] uppercase tracking-[0.25em] text-stone-500 -mt-1 font-medium">
                Cellular Skincare
              </span>
            </div>
          </router-link>
        </div>

        <!-- Desktop Navigation Links -->
        <nav class="hidden lg:flex items-center space-x-8 text-sm font-medium tracking-wide">
          <router-link
            to="/shop"
            class="text-stone-700 hover:text-stone-900 transition-colors py-1 relative after:absolute after:bottom-0 after:left-0 after:w-0 hover:after:w-full after:h-[1.5px] after:bg-[#292929] after:transition-all"
            active-class="!text-stone-950 font-semibold after:!w-full"
          >
            Shop All
          </router-link>

          <router-link
            to="/shop?category=face-serum"
            class="text-stone-700 hover:text-stone-900 transition-colors py-1 relative after:absolute after:bottom-0 after:left-0 after:w-0 hover:after:w-full after:h-[1.5px] after:bg-[#292929] after:transition-all"
          >
            Serums
          </router-link>

          <router-link
            to="/shop?category=moisturizer"
            class="text-stone-700 hover:text-stone-900 transition-colors py-1 relative after:absolute after:bottom-0 after:left-0 after:w-0 hover:after:w-full after:h-[1.5px] after:bg-[#292929] after:transition-all"
          >
            Moisturizers
          </router-link>

          <router-link
            to="/shop?category=sunscreen"
            class="text-stone-700 hover:text-stone-900 transition-colors py-1 relative after:absolute after:bottom-0 after:left-0 after:w-0 hover:after:w-full after:h-[1.5px] after:bg-[#292929] after:transition-all"
          >
            Sun Defense
          </router-link>

          <router-link
            to="/shop?category=skincare-essentials"
            class="text-stone-700 hover:text-stone-900 transition-colors py-1 relative after:absolute after:bottom-0 after:left-0 after:w-0 hover:after:w-full after:h-[1.5px] after:bg-[#292929] after:transition-all"
          >
            Ritual Kits
          </router-link>

          <router-link
            to="/about"
            class="text-stone-700 hover:text-stone-900 transition-colors py-1 relative after:absolute after:bottom-0 after:left-0 after:w-0 hover:after:w-full after:h-[1.5px] after:bg-[#292929] after:transition-all"
            active-class="!text-stone-950 font-semibold after:!w-full"
          >
            The Brand
          </router-link>

          <router-link
            to="/contact"
            class="text-stone-700 hover:text-stone-900 transition-colors py-1 relative after:absolute after:bottom-0 after:left-0 after:w-0 hover:after:w-full after:h-[1.5px] after:bg-[#292929] after:transition-all"
            active-class="!text-stone-950 font-semibold after:!w-full"
          >
            Contact
          </router-link>
        </nav>

        <!-- Right Action Icons: Search, Wishlist, Account, Cart -->
        <div class="flex items-center space-x-3 sm:space-x-5">
          <!-- Search Bar Trigger -->
          <div class="relative">
            <button
              @click="searchOpen = !searchOpen"
              class="p-2 text-stone-700 hover:text-stone-950 hover:bg-[#F2EAE0] rounded-full transition"
              title="Search SafeCell"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </button>

            <!-- Search Dropdown Popup -->
            <div
              v-if="searchOpen"
              class="absolute right-0 mt-3 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-stone-200 p-4 z-50 animate-in fade-in zoom-in-95 duration-200"
            >
              <form @submit.prevent="executeSearch" class="flex items-center border border-stone-200 rounded-xl overflow-hidden focus-within:border-stone-800 transition">
                <input
                  v-model="searchQuery"
                  type="text"
                  placeholder="Search serums, ceramides, SPF..."
                  class="w-full px-4 py-2.5 text-sm outline-none text-stone-800 placeholder-stone-400"
                  ref="searchInputRef"
                  autofocus
                />
                <button type="submit" class="bg-stone-900 text-white px-4 py-2.5 text-xs font-semibold hover:bg-black transition">
                  Search
                </button>
              </form>
              <div class="mt-3 flex items-center justify-between text-[11px] text-stone-500">
                <span>Popular:</span>
                <div class="flex space-x-2">
                  <button @click="quickSearch('Ceramide')" class="hover:text-stone-900 underline">Ceramide</button>
                  <button @click="quickSearch('Vitamin C')" class="hover:text-stone-900 underline">Vitamin C</button>
                  <button @click="quickSearch('SPF 50')" class="hover:text-stone-900 underline">SPF 50</button>
                </div>
              </div>
            </div>
          </div>

          <!-- Wishlist Icon -->
          <router-link
            to="/wishlist"
            class="relative p-2 text-stone-700 hover:text-stone-950 hover:bg-[#F2EAE0] rounded-full transition"
            title="Wishlist"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
            <span
              v-if="wishlistStore.count > 0"
              class="absolute -top-1 -right-1 w-4 h-4 bg-[#EBC8C5] text-[#292929] rounded-full text-[10px] font-bold flex items-center justify-center"
            >
              {{ wishlistStore.count }}
            </span>
          </router-link>

          <!-- User Account / Admin Link -->
          <div class="relative">
            <template v-if="authStore.isAuthenticated">
              <button
                @click="accountMenuOpen = !accountMenuOpen"
                class="flex items-center space-x-2 p-1.5 pl-2.5 text-stone-700 hover:text-stone-950 hover:bg-[#F2EAE0] rounded-full transition text-sm font-medium"
              >
                <span class="w-7 h-7 rounded-full bg-[#FAF7F2] border border-stone-300 flex items-center justify-center font-serif text-xs font-bold text-stone-800">
                  {{ authStore.user?.name?.charAt(0) || 'U' }}
                </span>
                <span class="hidden md:inline text-xs font-semibold max-w-[80px] truncate">
                  {{ authStore.user?.name?.split(' ')[0] }}
                </span>
              </button>

              <!-- Account Dropdown Menu -->
              <div
                v-if="accountMenuOpen"
                class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-stone-200 py-2 z-50 text-sm"
              >
                <div class="px-4 py-2 border-b border-stone-100">
                  <p class="font-semibold text-stone-900 truncate">{{ authStore.user?.name }}</p>
                  <p class="text-xs text-stone-500 truncate">{{ authStore.user?.email }}</p>
                  <span v-if="authStore.isAdmin" class="inline-block mt-1 px-2 py-0.5 text-[10px] font-bold rounded-full bg-stone-900 text-[#FAF7F2]">
                    Administrator
                  </span>
                </div>

                <!-- Admin panel link if admin -->
                <router-link
                  v-if="authStore.isAdmin"
                  to="/admin"
                  @click="accountMenuOpen = false"
                  class="flex items-center px-4 py-2.5 text-amber-700 hover:bg-amber-50 font-semibold"
                >
                  <span class="mr-2">⚙</span> Admin Dashboard
                </router-link>

                <router-link
                  to="/account/orders"
                  @click="accountMenuOpen = false"
                  class="flex items-center px-4 py-2 text-stone-700 hover:bg-stone-50"
                >
                  My Orders
                </router-link>
                <router-link
                  to="/account/addresses"
                  @click="accountMenuOpen = false"
                  class="flex items-center px-4 py-2 text-stone-700 hover:bg-stone-50"
                >
                  Saved Addresses
                </router-link>
                <router-link
                  to="/account/profile"
                  @click="accountMenuOpen = false"
                  class="flex items-center px-4 py-2 text-stone-700 hover:bg-stone-50"
                >
                  Account Settings
                </router-link>

                <div class="border-t border-stone-100 mt-2 pt-2">
                  <button
                    @click="handleLogout"
                    class="w-full text-left px-4 py-2 text-rose-600 hover:bg-rose-50 text-xs font-semibold"
                  >
                    Sign Out
                  </button>
                </div>
              </div>
            </template>

            <template v-else>
              <router-link
                to="/login"
                class="p-2 text-stone-700 hover:text-stone-950 hover:bg-[#F2EAE0] rounded-full transition inline-flex items-center"
                title="Sign In"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
              </router-link>
            </template>
          </div>

          <!-- Shopping Bag Button (Opens Cart Drawer) -->
          <button
            @click="cartStore.openDrawer"
            class="relative p-2.5 bg-stone-900 text-white rounded-full hover:bg-black transition-transform hover:scale-105 shadow-md flex items-center justify-center"
            title="Shopping Bag"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <span
              v-if="cartStore.itemsCount > 0"
              class="absolute -top-1 -right-1 w-5 h-5 bg-[#EBC8C5] text-[#292929] rounded-full text-[11px] font-bold flex items-center justify-center shadow"
            >
              {{ cartStore.itemsCount }}
            </span>
          </button>
        </div>
      </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div
      v-if="mobileMenuOpen"
      class="lg:hidden bg-[#FAF7F2] border-t border-[#F2EAE0] px-6 py-6 space-y-4 shadow-xl"
    >
      <router-link
        to="/shop"
        @click="mobileMenuOpen = false"
        class="block text-base font-medium text-stone-800 hover:text-black py-1"
      >
        Shop All Skincare
      </router-link>
      <router-link
        to="/shop?category=face-serum"
        @click="mobileMenuOpen = false"
        class="block text-base font-medium text-stone-800 hover:text-black py-1"
      >
        Face Serums
      </router-link>
      <router-link
        to="/shop?category=moisturizer"
        @click="mobileMenuOpen = false"
        class="block text-base font-medium text-stone-800 hover:text-black py-1"
      >
        Moisturizers & Creams
      </router-link>
      <router-link
        to="/shop?category=sunscreen"
        @click="mobileMenuOpen = false"
        class="block text-base font-medium text-stone-800 hover:text-black py-1"
      >
        Sun Defense SPF 50+
      </router-link>
      <router-link
        to="/shop?category=face-wash"
        @click="mobileMenuOpen = false"
        class="block text-base font-medium text-stone-800 hover:text-black py-1"
      >
        Cleansers
      </router-link>
      <router-link
        to="/shop?category=body-lotion"
        @click="mobileMenuOpen = false"
        class="block text-base font-medium text-stone-800 hover:text-black py-1"
      >
        Body Care
      </router-link>
      <router-link
        to="/about"
        @click="mobileMenuOpen = false"
        class="block text-base font-medium text-stone-800 hover:text-black py-1"
      >
        About SafeCell
      </router-link>
      <router-link
        to="/contact"
        @click="mobileMenuOpen = false"
        class="block text-base font-medium text-stone-800 hover:text-black py-1"
      >
        Contact & Advisor
      </router-link>

      <div class="pt-4 border-t border-stone-200">
        <template v-if="authStore.isAuthenticated">
          <router-link
            v-if="authStore.isAdmin"
            to="/admin"
            @click="mobileMenuOpen = false"
            class="block py-2 text-amber-700 font-bold"
          >
            ⚙ Admin Dashboard
          </router-link>
          <router-link
            to="/account/orders"
            @click="mobileMenuOpen = false"
            class="block py-2 text-stone-800 font-medium"
          >
            My Orders
          </router-link>
          <button
            @click="handleLogout"
            class="block py-2 text-rose-600 font-medium text-sm"
          >
            Sign Out
          </button>
        </template>
        <template v-else>
          <div class="flex space-x-3 pt-2">
            <router-link
              to="/login"
              @click="mobileMenuOpen = false"
              class="flex-1 text-center py-2.5 rounded-xl border border-stone-300 font-semibold text-sm text-stone-800"
            >
              Sign In
            </router-link>
            <router-link
              to="/register"
              @click="mobileMenuOpen = false"
              class="flex-1 text-center py-2.5 rounded-xl bg-stone-900 text-white font-semibold text-sm hover:bg-black"
            >
              Join SafeCell
            </router-link>
          </div>
        </template>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/authStore';
import { useCartStore } from '@/stores/cartStore';
import { useWishlistStore } from '@/stores/wishlistStore';

const router = useRouter();
const authStore = useAuthStore();
const cartStore = useCartStore();
const wishlistStore = useWishlistStore();

const mobileMenuOpen = ref(false);
const searchOpen = ref(false);
const searchQuery = ref('');
const accountMenuOpen = ref(false);

const executeSearch = () => {
  if (searchQuery.value.trim()) {
    router.push({ path: '/shop', query: { search: searchQuery.value.trim() } });
    searchOpen.value = false;
  }
};

const quickSearch = (term) => {
  searchQuery.value = term;
  executeSearch();
};

const handleLogout = async () => {
  accountMenuOpen.value = false;
  mobileMenuOpen.value = false;
  await authStore.logout();
  router.push('/login');
};
</script>
