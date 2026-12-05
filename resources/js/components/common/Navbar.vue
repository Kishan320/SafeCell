<template>
  <header class="sticky top-0 z-40">
    <div class="bg-white/95 backdrop-blur-md border-b border-[#F0E4E2]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-6 h-16">

          <!-- Mobile Menu Toggle -->
          <div class="flex items-center lg:hidden">
            <button
              @click="mobileMenuOpen = !mobileMenuOpen"
              class="p-2 -ml-2 rounded-lg text-[#292323] hover:bg-[#F9F2F0] focus:outline-none transition-colors cursor-pointer"
              aria-label="Toggle Navigation"
            >
              <Menu v-if="!mobileMenuOpen" class="w-5 h-5" />
              <X v-else class="w-5 h-5" />
            </button>
          </div>

          <!-- SafeCell Brand Logo -->
          <div class="flex-shrink-0 flex items-center">
            <router-link
              to="/"
              class="font-serif text-2xl font-semibold tracking-[0.14em] text-[#292323] whitespace-nowrap shrink-0 hover:text-[#B26772] transition-colors"
            >
              SAFECELL
            </router-link>
          </div>

          <!-- Desktop Navigation: dynamic cosmetics categories from catalog -->
          <nav class="hidden lg:flex items-center gap-7 text-sm font-medium text-[#5C4E4E]">
            <router-link
              to="/shop"
              class="whitespace-nowrap shrink-0 hover:text-[#292323] transition-colors relative py-1 after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[1.5px] after:w-0 after:bg-[#C77D87] hover:after:w-full after:transition-all"
              :class="isActiveCategory(null) ? 'text-[#292323] after:w-full font-semibold' : ''"
            >
              All Products
            </router-link>

            <router-link
              v-for="cat in navCategories"
              :key="cat.id"
              :to="`/shop?category=${cat.slug}`"
              class="whitespace-nowrap shrink-0 hover:text-[#292323] transition-colors relative py-1 after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[1.5px] after:w-0 after:bg-[#C77D87] hover:after:w-full after:transition-all"
              :class="isActiveCategory(cat.slug) ? 'text-[#292323] after:w-full font-semibold' : ''"
            >
              {{ cat.name }}
            </router-link>
          </nav>

          <!-- Right Action Icons: Search, Wishlist, Account, Cart -->
          <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
            <!-- Search Bar Trigger -->
            <div class="relative">
              <button
                @click="searchOpen = !searchOpen"
                class="p-2.5 rounded-lg text-[#292323] hover:bg-[#F9F2F0] transition-colors cursor-pointer"
                title="Search SafeCell"
              >
                <Search class="w-[18px] h-[18px]" />
              </button>

              <!-- Search Dropdown Popup -->
              <div
                v-if="searchOpen"
                class="absolute right-0 mt-3 w-80 sm:w-96 bg-white rounded-xl shadow-xl border border-[#F0E4E2] p-4 z-50 fade-in"
              >
                <form @submit.prevent="executeSearch" class="flex items-center gap-2">
                  <div class="relative flex-1">
                    <Search class="w-4 h-4 text-[#726161] absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                      v-model="searchQuery"
                      type="text"
                      placeholder="Search serums, ceramides, SPF..."
                      class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-white border border-[#E4D3CF] text-sm text-[#292323] placeholder-[#9A8989] focus:outline-none focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 transition"
                      ref="searchInputRef"
                      autofocus
                    />
                  </div>
                  <button
                    type="submit"
                    class="px-5 py-2.5 rounded-lg bg-[#292323] text-white text-sm font-medium hover:bg-[#3F3636] transition-colors cursor-pointer"
                  >
                    Search
                  </button>
                </form>
                <div class="mt-3 flex items-center justify-between text-[11px] text-[#726161]">
                  <span class="font-medium uppercase tracking-wide">Popular:</span>
                  <div class="flex space-x-2">
                    <button @click="quickSearch('Ceramide')" class="text-[#AD626D] hover:text-[#B26772] underline underline-offset-2 transition-colors cursor-pointer">Ceramide</button>
                    <button @click="quickSearch('Vitamin C')" class="text-[#AD626D] hover:text-[#B26772] underline underline-offset-2 transition-colors cursor-pointer">Vitamin C</button>
                    <button @click="quickSearch('SPF 50')" class="text-[#AD626D] hover:text-[#B26772] underline underline-offset-2 transition-colors cursor-pointer">SPF 50</button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Wishlist Icon -->
            <router-link
              to="/wishlist"
              class="relative p-2.5 rounded-lg text-[#292323] hover:bg-[#F9F2F0] transition-colors"
              title="Wishlist"
            >
              <Heart class="w-[18px] h-[18px]" />
              <span
                v-if="wishlistStore.count > 0"
                class="absolute top-1 right-1 min-w-[16px] h-4 px-1 rounded-full bg-[#C77D87] text-white text-[10px] font-semibold flex items-center justify-center tabular-nums"
              >
                {{ wishlistStore.count }}
              </span>
            </router-link>

            <!-- User Account / Admin Link -->
            <div class="relative">
              <template v-if="authStore.isAuthenticated">
                <button
                  @click="accountMenuOpen = !accountMenuOpen"
                  class="flex items-center gap-2 pl-1.5 pr-2.5 py-1.5 rounded-lg border border-[#E4D3CF] hover:border-[#C77D87] text-xs font-medium text-[#292323] transition-colors whitespace-nowrap shrink-0 cursor-pointer"
                >
                  <span class="w-7 h-7 rounded-full gradient-primary flex items-center justify-center text-xs font-semibold text-white">
                    {{ authStore.user?.name?.charAt(0) || 'U' }}
                  </span>
                  <span class="hidden md:inline max-w-[80px] truncate">
                    {{ authStore.user?.name?.split(' ')[0] }}
                  </span>
                </button>

                <!-- Account Dropdown Menu -->
                <div
                  v-if="accountMenuOpen"
                  class="absolute right-0 mt-2 w-64 rounded-xl bg-white border border-[#F0E4E2] shadow-xl py-2 z-50 text-sm"
                >
                  <div class="px-4 py-2.5 border-b border-[#F0E4E2]">
                    <p class="text-xs font-semibold text-[#292323] truncate">{{ authStore.user?.name }}</p>
                    <p class="text-[11px] text-[#726161] truncate">{{ authStore.user?.email }}</p>
                    <span
                      v-if="authStore.isAdmin"
                      class="inline-flex mt-1.5 items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#EEF5F8] text-[#4E7D96]"
                    >
                      Administrator
                    </span>
                  </div>

                  <!-- Admin panel link if admin -->
                  <div class="px-2 py-1.5 border-b border-[#F0E4E2]">
                    <router-link
                      v-if="authStore.isAdmin"
                      to="/admin"
                      @click="accountMenuOpen = false"
                      class="flex items-center gap-2.5 px-2.5 py-2 text-xs font-semibold text-[#4E7D96] rounded-lg hover:bg-[#FFF9F7] transition-colors"
                    >
                      <LayoutDashboard class="w-4 h-4 text-[#4E7D96]" /> Admin Dashboard
                    </router-link>
                  </div>

                  <div class="px-2 py-1.5 space-y-0.5">
                    <router-link
                      to="/account/orders"
                      @click="accountMenuOpen = false"
                      class="flex items-center px-2.5 py-2 text-xs font-medium text-[#292323] rounded-lg hover:bg-[#FFF9F7] transition-colors"
                    >
                      My Orders
                    </router-link>
                    <router-link
                      to="/account/addresses"
                      @click="accountMenuOpen = false"
                      class="flex items-center px-2.5 py-2 text-xs font-medium text-[#292323] rounded-lg hover:bg-[#FFF9F7] transition-colors"
                    >
                      Saved Addresses
                    </router-link>
                    <router-link
                      to="/account/profile"
                      @click="accountMenuOpen = false"
                      class="flex items-center px-2.5 py-2 text-xs font-medium text-[#292323] rounded-lg hover:bg-[#FFF9F7] transition-colors"
                    >
                      Account Settings
                    </router-link>
                  </div>

                  <div class="px-2 pt-1.5 border-t border-[#F0E4E2]">
                    <button
                      @click="handleLogout"
                      class="w-full flex items-center gap-2 px-2.5 py-1.5 text-xs font-medium text-[#DC5656] rounded-md hover:bg-[#FCEEEE] transition-colors cursor-pointer"
                    >
                      <LogOut class="w-3.5 h-3.5" /> Sign Out
                    </button>
                  </div>
                </div>
              </template>

              <template v-else>
                <router-link
                  to="/login"
                  class="p-2.5 rounded-lg text-[#292323] hover:bg-[#F9F2F0] transition-colors inline-flex items-center"
                  title="Sign In"
                >
                  <User class="w-[18px] h-[18px]" />
                </router-link>
              </template>
            </div>

            <!-- Shopping Bag Button (Opens Cart Drawer) -->
            <button
              @click="cartStore.openDrawer"
              class="relative p-2.5 rounded-lg bg-[#292323] text-white hover:bg-[#3F3636] transition-colors flex items-center justify-center cursor-pointer"
              title="Shopping Bag"
            >
              <ShoppingBag class="w-[18px] h-[18px]" />
              <span
                v-if="cartStore.itemsCount > 0"
                class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-[#C77D87] text-white text-[10px] font-semibold flex items-center justify-center tabular-nums shadow"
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
        class="lg:hidden border-t border-[#F0E4E2] bg-white px-4 py-4 space-y-1.5"
      >
        <router-link
          to="/shop"
          @click="mobileMenuOpen = false"
          class="block px-3 py-2.5 rounded-lg text-sm font-medium text-[#292323] hover:bg-[#FFF9F7] transition-colors"
        >
          All Products
        </router-link>
        <router-link
          v-for="cat in navCategories"
          :key="cat.id"
          :to="`/shop?category=${cat.slug}`"
          @click="mobileMenuOpen = false"
          class="block px-3 py-2.5 rounded-lg text-sm font-medium text-[#292323] hover:bg-[#FFF9F7] transition-colors"
        >
          {{ cat.name }}
        </router-link>

        <div class="pt-3 border-t border-[#F0E4E2] space-y-1.5">
          <template v-if="authStore.isAuthenticated">
            <router-link
              v-if="authStore.isAdmin"
              to="/admin"
              @click="mobileMenuOpen = false"
              class="flex items-center gap-2 px-3 py-2.5 rounded-lg bg-[#EEF5F8] text-[#4E7D96] font-semibold text-sm transition-colors"
            >
              <LayoutDashboard class="w-4 h-4" /> Admin Dashboard
            </router-link>
            <router-link
              to="/account/orders"
              @click="mobileMenuOpen = false"
              class="block px-3 py-2.5 rounded-lg text-[#292323] font-medium text-sm hover:bg-[#FFF9F7] transition-colors"
            >
              My Orders
            </router-link>
            <button
              @click="handleLogout"
              class="w-full flex items-center gap-2 px-3 py-2.5 rounded-lg text-[#DC5656] font-medium text-sm hover:bg-[#FCEEEE] transition-colors text-left cursor-pointer"
            >
              <LogOut class="w-4 h-4" /> Sign Out
            </button>
          </template>
          <template v-else>
            <div class="grid grid-cols-2 gap-2 pt-1">
              <router-link
                to="/login"
                @click="mobileMenuOpen = false"
                class="text-center py-2.5 rounded-lg border border-[#E4D3CF] bg-white text-[#292323] font-medium text-sm hover:border-[#C77D87] hover:text-[#B26772] transition-colors"
              >
                Sign In
              </router-link>
              <router-link
                to="/register"
                @click="mobileMenuOpen = false"
                class="text-center py-2.5 rounded-lg bg-[#C77D87] text-white font-medium text-sm hover:bg-[#B26772] transition-colors"
              >
                Join SafeCell
              </router-link>
            </div>
          </template>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { Heart, LayoutDashboard, LogOut, Menu, Search, ShoppingBag, User, X } from 'lucide-vue-next';
import { useAuthStore } from '@/stores/authStore';
import { useCartStore } from '@/stores/cartStore';
import { useWishlistStore } from '@/stores/wishlistStore';
import { useCategoryStore } from '@/stores/categoryStore';

const router = useRouter();
const route = useRoute();
const authStore = useAuthStore();
const cartStore = useCartStore();
const wishlistStore = useWishlistStore();
const categoryStore = useCategoryStore();

const mobileMenuOpen = ref(false);
const searchOpen = ref(false);
const searchQuery = ref('');
const accountMenuOpen = ref(false);

// Cosmetics catalog navigation: All Products + featured categories from the database
const navCategories = computed(() =>
  categoryStore.categories.filter((cat) => cat.is_featured).slice(0, 6)
);

const isActiveCategory = (slug) =>
  slug === null
    ? route.path === '/shop' && !route.query.category
    : route.query.category === slug;

onMounted(() => {
  if (!categoryStore.categories.length) {
    categoryStore.fetchCategoriesAndBrands();
  }
});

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
