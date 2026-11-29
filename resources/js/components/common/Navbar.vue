<template>
  <header class="sticky top-0 z-40 bg-card border-b border-border transition">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        
        <!-- Mobile Menu Toggle -->
        <div class="flex items-center lg:hidden">
          <button
            @click="mobileMenuOpen = !mobileMenuOpen"
            class="p-2 text-muted-foreground hover:text-foreground focus:outline-none"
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
          <router-link to="/" class="flex items-center space-x-2.5 group">
            <span class="w-8 h-8 gradient-primary rounded-lg flex items-center justify-center text-primary-foreground font-bold text-base shadow-sm group-hover:scale-105 transition-transform duration-200">
              S
            </span>
            <span class="text-xl font-extrabold tracking-tight text-foreground">
              SAFE<span class="text-primary">CELL</span>
            </span>
          </router-link>
        </div>

        <!-- Desktop Navigation Links -->
        <nav class="hidden lg:flex items-center space-x-1 text-sm font-medium">
          <router-link
            to="/shop"
            class="px-3 py-2 rounded-lg text-muted-foreground nav-item-hover transition-colors"
            active-class="nav-item-active !font-semibold"
          >
            Shop All
          </router-link>

          <router-link
            to="/shop?category=face-serum"
            class="px-3 py-2 rounded-lg text-muted-foreground nav-item-hover transition-colors"
            active-class="nav-item-active !font-semibold"
          >
            Serums
          </router-link>

          <router-link
            to="/shop?category=moisturizer"
            class="px-3 py-2 rounded-lg text-muted-foreground nav-item-hover transition-colors"
            active-class="nav-item-active !font-semibold"
          >
            Moisturizers
          </router-link>

          <router-link
            to="/shop?category=sunscreen"
            class="px-3 py-2 rounded-lg text-muted-foreground nav-item-hover transition-colors"
            active-class="nav-item-active !font-semibold"
          >
            Sun Defense
          </router-link>

          <router-link
            to="/shop?category=skincare-essentials"
            class="px-3 py-2 rounded-lg text-muted-foreground nav-item-hover transition-colors"
            active-class="nav-item-active !font-semibold"
          >
            Ritual Kits
          </router-link>

          <router-link
            to="/about"
            class="px-3 py-2 rounded-lg text-muted-foreground nav-item-hover transition-colors"
            active-class="nav-item-active !font-semibold"
          >
            The Brand
          </router-link>

          <router-link
            to="/contact"
            class="px-3 py-2 rounded-lg text-muted-foreground nav-item-hover transition-colors"
            active-class="nav-item-active !font-semibold"
          >
            Contact
          </router-link>
        </nav>

        <!-- Right Action Icons: Search, Wishlist, Account, Cart -->
        <div class="flex items-center space-x-2 sm:space-x-3">
          <!-- Search Bar Trigger -->
          <div class="relative">
            <button
              @click="searchOpen = !searchOpen"
              class="p-2 text-muted-foreground hover:text-foreground hover:bg-muted rounded-lg transition"
              title="Search SafeCell"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </button>

            <!-- Search Dropdown Popup -->
            <div
              v-if="searchOpen"
              class="absolute right-0 mt-3 w-80 sm:w-96 bg-card rounded-xl shadow-(--shadow-card-lg) border border-border p-4 z-50 fade-in"
            >
              <form @submit.prevent="executeSearch" class="flex items-center border border-border rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-primary/30 transition">
                <input
                  v-model="searchQuery"
                  type="text"
                  placeholder="Search serums, ceramides, SPF..."
                  class="w-full px-4 py-2.5 text-sm outline-none text-foreground placeholder:text-muted-foreground bg-card"
                  ref="searchInputRef"
                  autofocus
                />
                <button type="submit" class="bg-primary text-primary-foreground px-4 py-2.5 text-xs font-semibold hover:bg-primary/90 transition">
                  Search
                </button>
              </form>
              <div class="mt-3 flex items-center justify-between text-[11px] text-muted-foreground">
                <span>Popular:</span>
                <div class="flex space-x-2">
                  <button @click="quickSearch('Ceramide')" class="hover:text-primary underline">Ceramide</button>
                  <button @click="quickSearch('Vitamin C')" class="hover:text-primary underline">Vitamin C</button>
                  <button @click="quickSearch('SPF 50')" class="hover:text-primary underline">SPF 50</button>
                </div>
              </div>
            </div>
          </div>

          <!-- Wishlist Icon -->
          <router-link
            to="/wishlist"
            class="relative p-2 text-muted-foreground hover:text-foreground hover:bg-muted rounded-lg transition"
            title="Wishlist"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
            <span
              v-if="wishlistStore.count > 0"
              class="absolute -top-1 -right-1 w-4 h-4 bg-primary text-primary-foreground rounded-full text-[10px] font-bold flex items-center justify-center"
            >
              {{ wishlistStore.count }}
            </span>
          </router-link>

          <!-- User Account / Admin Link -->
          <div class="relative">
            <template v-if="authStore.isAuthenticated">
              <button
                @click="accountMenuOpen = !accountMenuOpen"
                class="flex items-center space-x-2 p-1.5 pl-2 text-muted-foreground hover:text-foreground hover:bg-muted rounded-lg transition text-sm font-medium"
              >
                <span class="w-7 h-7 rounded-full gradient-primary flex items-center justify-center text-xs font-bold text-primary-foreground">
                  {{ authStore.user?.name?.charAt(0) || 'U' }}
                </span>
                <span class="hidden md:inline text-xs font-semibold text-foreground max-w-[80px] truncate">
                  {{ authStore.user?.name?.split(' ')[0] }}
                </span>
              </button>

              <!-- Account Dropdown Menu -->
              <div
                v-if="accountMenuOpen"
                class="absolute right-0 mt-3 w-56 bg-card rounded-xl shadow-(--shadow-card-lg) border border-border py-2 z-50 text-sm"
              >
                <div class="px-4 py-2 border-b border-border">
                  <p class="font-semibold text-foreground truncate">{{ authStore.user?.name }}</p>
                  <p class="text-xs text-muted-foreground truncate">{{ authStore.user?.email }}</p>
                  <span v-if="authStore.isAdmin" class="inline-block mt-1 px-2 py-0.5 text-[10px] font-bold rounded-full bg-violet-bg text-violet">
                    Administrator
                  </span>
                </div>

                <!-- Admin panel link if admin -->
                <router-link
                  v-if="authStore.isAdmin"
                  to="/admin"
                  @click="accountMenuOpen = false"
                  class="flex items-center px-4 py-2.5 text-violet hover:bg-violet-bg font-semibold"
                >
                  <span class="mr-2">⚙</span> Admin Dashboard
                </router-link>

                <router-link
                  to="/account/orders"
                  @click="accountMenuOpen = false"
                  class="flex items-center px-4 py-2 text-foreground nav-item-hover"
                >
                  My Orders
                </router-link>
                <router-link
                  to="/account/addresses"
                  @click="accountMenuOpen = false"
                  class="flex items-center px-4 py-2 text-foreground nav-item-hover"
                >
                  Saved Addresses
                </router-link>
                <router-link
                  to="/account/profile"
                  @click="accountMenuOpen = false"
                  class="flex items-center px-4 py-2 text-foreground nav-item-hover"
                >
                  Account Settings
                </router-link>

                <div class="border-t border-border mt-2 pt-2">
                  <button
                    @click="handleLogout"
                    class="w-full text-left px-4 py-2 text-danger hover:bg-danger-bg text-xs font-semibold"
                  >
                    Sign Out
                  </button>
                </div>
              </div>
            </template>

            <template v-else>
              <router-link
                to="/login"
                class="p-2 text-muted-foreground hover:text-foreground hover:bg-muted rounded-lg transition inline-flex items-center"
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
            class="relative p-2.5 bg-primary text-primary-foreground rounded-lg hover:bg-primary/90 transition-transform hover:scale-105 shadow-sm flex items-center justify-center"
            title="Shopping Bag"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <span
              v-if="cartStore.itemsCount > 0"
              class="absolute -top-1 -right-1 w-5 h-5 bg-violet text-primary-foreground rounded-full text-[11px] font-bold flex items-center justify-center shadow"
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
      class="lg:hidden bg-card border-t border-border px-6 py-6 space-y-1 shadow-xl"
    >
      <router-link
        to="/shop"
        @click="mobileMenuOpen = false"
        class="block px-3 py-2 rounded-lg text-sm font-medium text-foreground nav-item-hover"
      >
        Shop All Skincare
      </router-link>
      <router-link
        to="/shop?category=face-serum"
        @click="mobileMenuOpen = false"
        class="block px-3 py-2 rounded-lg text-sm font-medium text-foreground nav-item-hover"
      >
        Face Serums
      </router-link>
      <router-link
        to="/shop?category=moisturizer"
        @click="mobileMenuOpen = false"
        class="block px-3 py-2 rounded-lg text-sm font-medium text-foreground nav-item-hover"
      >
        Moisturizers & Creams
      </router-link>
      <router-link
        to="/shop?category=sunscreen"
        @click="mobileMenuOpen = false"
        class="block px-3 py-2 rounded-lg text-sm font-medium text-foreground nav-item-hover"
      >
        Sun Defense SPF 50+
      </router-link>
      <router-link
        to="/shop?category=face-wash"
        @click="mobileMenuOpen = false"
        class="block px-3 py-2 rounded-lg text-sm font-medium text-foreground nav-item-hover"
      >
        Cleansers
      </router-link>
      <router-link
        to="/shop?category=body-lotion"
        @click="mobileMenuOpen = false"
        class="block px-3 py-2 rounded-lg text-sm font-medium text-foreground nav-item-hover"
      >
        Body Care
      </router-link>
      <router-link
        to="/about"
        @click="mobileMenuOpen = false"
        class="block px-3 py-2 rounded-lg text-sm font-medium text-foreground nav-item-hover"
      >
        About SafeCell
      </router-link>
      <router-link
        to="/contact"
        @click="mobileMenuOpen = false"
        class="block px-3 py-2 rounded-lg text-sm font-medium text-foreground nav-item-hover"
      >
        Contact & Advisor
      </router-link>

      <div class="pt-4 border-t border-border">
        <template v-if="authStore.isAuthenticated">
          <router-link
            v-if="authStore.isAdmin"
            to="/admin"
            @click="mobileMenuOpen = false"
            class="block px-3 py-2 rounded-lg text-violet bg-violet-bg font-semibold text-sm"
          >
            ⚙ Admin Dashboard
          </router-link>
          <router-link
            to="/account/orders"
            @click="mobileMenuOpen = false"
            class="block px-3 py-2 rounded-lg text-foreground font-medium text-sm nav-item-hover"
          >
            My Orders
          </router-link>
          <button
            @click="handleLogout"
            class="block px-3 py-2 rounded-lg text-danger font-medium text-sm hover:bg-danger-bg w-full text-left"
          >
            Sign Out
          </button>
        </template>
        <template v-else>
          <div class="flex space-x-3 pt-2">
            <router-link
              to="/login"
              @click="mobileMenuOpen = false"
              class="flex-1 text-center py-2.5 rounded-lg border border-border bg-card font-semibold text-sm text-foreground hover:bg-muted transition"
            >
              Sign In
            </router-link>
            <router-link
              to="/register"
              @click="mobileMenuOpen = false"
              class="flex-1 text-center py-2.5 rounded-lg bg-primary text-primary-foreground font-semibold text-sm hover:bg-primary/90 transition"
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
