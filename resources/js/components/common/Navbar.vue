<template>
  <header class="sticky top-0 z-40">
    <div
      class="transition-all duration-300 border-b"
      :class="scrolled
        ? 'bg-white/94 backdrop-blur-lg border-[#E2D5C7] shadow-[0_8px_30px_rgba(38,32,30,0.06)]'
        : 'bg-[#FFFCFA]/90 backdrop-blur-md border-[#EFE6DD]'"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-4 h-[70px]">
          <!-- Mobile Menu Toggle -->
          <div class="flex items-center lg:hidden">
            <button
              type="button"
              @click="mobileMenuOpen = !mobileMenuOpen"
              class="p-2 -ml-2 rounded-full text-[#26201E] hover:bg-[#F8E6EA] transition-colors cursor-pointer"
              aria-label="Toggle Navigation"
            >
              <Menu v-if="!mobileMenuOpen" class="w-5 h-5" />
              <X v-else class="w-5 h-5" />
            </button>
          </div>

          <!-- Brand Logo -->
          <router-link to="/" class="flex items-center gap-2.5 shrink-0 group" aria-label="SafeCell Home">
            <img
              src="/storage/company/safecell-fav-icon.png"
              alt="SafeCell"
              class="h-8 w-8 object-contain"
              @error="$event.target.style.display = 'none'"
            />
            <div class="flex flex-col leading-none">
              <span class="font-serif text-2xl font-semibold tracking-[0.2em] text-[#26201E] group-hover:text-[#9E7B3B] transition-colors">
                SAFECELL
              </span>
              <span class="hidden sm:block text-[9px] tracking-[0.26em] uppercase text-[#C29D57] font-medium mt-0.5">
                Rejuvenation • Protection • Purity
              </span>
            </div>
          </router-link>

          <!-- Desktop Nav -->
          <nav class="hidden lg:flex items-center gap-7 text-[13px] font-medium tracking-[0.04em] text-[#594D48]" aria-label="Primary">
            <router-link
              v-for="item in navLinks"
              :key="item.to"
              :to="item.to"
              class="whitespace-nowrap shrink-0 hover:text-[#26201E] transition-colors relative py-1 after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-px after:w-0 after:bg-[#C29D57] hover:after:w-full after:transition-all after:duration-300"
              :class="item.to === '/shop' && route.path === '/shop' ? 'text-[#26201E] after:w-full font-semibold' : ''"
            >
              {{ item.label }}
            </router-link>
          </nav>

          <!-- Right Actions -->
          <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
            <router-link
              to="/#choose-pack"
              class="hidden xl:inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#26201E] text-white text-xs font-medium tracking-[0.08em] uppercase hover:bg-[#9E7B3B] transition-colors whitespace-nowrap"
            >
              Shop Packs
            </router-link>

            <router-link
              to="/wishlist"
              class="relative p-2.5 rounded-full text-[#26201E] hover:bg-[#F8E6EA] transition-colors"
              title="Wishlist"
              aria-label="Wishlist"
            >
              <Heart class="w-[18px] h-[18px]" stroke-width="1.6" />
              <span
                v-if="wishlistStore.count > 0"
                class="absolute top-1 right-1 min-w-[16px] h-4 px-1 rounded-full bg-[#C29D57] text-white text-[10px] font-semibold flex items-center justify-center tabular-nums"
              >
                {{ wishlistStore.count }}
              </span>
            </router-link>

            <!-- Account -->
            <div class="relative">
              <template v-if="authStore.isAuthenticated">
                <button
                  type="button"
                  @click="accountMenuOpen = !accountMenuOpen"
                  class="flex items-center gap-2 pl-1 pr-2.5 py-1 rounded-full border border-[#E2D5C7] hover:border-[#C29D57] text-xs font-medium text-[#26201E] transition-colors whitespace-nowrap cursor-pointer"
                >
                  <span class="w-7 h-7 rounded-full bg-[#26201E] flex items-center justify-center text-[11px] font-semibold text-[#DFC690]">
                    {{ authStore.user?.name?.charAt(0) || 'U' }}
                  </span>
                  <span class="hidden md:inline max-w-[80px] truncate">
                    {{ authStore.user?.name?.split(' ')[0] }}
                  </span>
                </button>

                <div
                  v-if="accountMenuOpen"
                  class="absolute right-0 mt-2 w-60 rounded-2xl bg-white border border-[#E2D5C7] shadow-xl py-2 z-50 text-sm"
                >
                  <div class="px-4 py-2.5 border-b border-[#EFE6DD]">
                    <p class="text-xs font-semibold text-[#26201E] truncate">{{ authStore.user?.name }}</p>
                    <p class="text-[11px] text-[#7C6E68] truncate">{{ authStore.user?.email }}</p>
                  </div>
                  <div v-if="authStore.isAdmin" class="px-2 py-1.5 border-b border-[#EFE6DD]">
                    <router-link
                      to="/admin"
                      @click="accountMenuOpen = false"
                      class="flex items-center gap-2 px-2.5 py-2 text-xs font-semibold text-[#9E7B3B] rounded-xl hover:bg-[#F7F1EB]"
                    >
                      <LayoutDashboard class="w-4 h-4" /> Admin Dashboard
                    </router-link>
                  </div>
                  <div class="px-2 py-1.5 space-y-0.5">
                    <router-link to="/account/orders" @click="accountMenuOpen = false" class="block px-2.5 py-2 text-xs text-[#26201E] rounded-xl hover:bg-[#F7F1EB]">My Orders</router-link>
                    <router-link to="/account/addresses" @click="accountMenuOpen = false" class="block px-2.5 py-2 text-xs text-[#26201E] rounded-xl hover:bg-[#F7F1EB]">Saved Addresses</router-link>
                    <router-link to="/account/profile" @click="accountMenuOpen = false" class="block px-2.5 py-2 text-xs text-[#26201E] rounded-xl hover:bg-[#F7F1EB]">Profile</router-link>
                  </div>
                  <div class="px-2 pt-1.5 border-t border-[#EFE6DD]">
                    <button
                      type="button"
                      @click="handleLogout"
                      class="w-full flex items-center gap-2 px-2.5 py-2 text-xs font-medium text-[#DC5656] rounded-xl hover:bg-[#FCEEEE] cursor-pointer"
                    >
                      <LogOut class="w-3.5 h-3.5" /> Sign Out
                    </button>
                  </div>
                </div>
              </template>
              <template v-else>
                <router-link
                  to="/login"
                  class="p-2.5 rounded-full text-[#26201E] hover:bg-[#F8E6EA] transition-colors inline-flex items-center"
                  title="Sign In"
                  aria-label="Sign In"
                >
                  <User class="w-[18px] h-[18px]" stroke-width="1.6" />
                </router-link>
              </template>
            </div>

            <!-- Shopping Bag Link (Opens dedicated /cart page) -->
            <router-link
              to="/cart"
              class="relative p-2.5 rounded-full bg-[#F8E6EA] border border-[#E8C4CD] text-[#26201E] hover:bg-[#26201E] hover:text-white hover:border-[#26201E] transition-all inline-flex items-center justify-center"
              title="Shopping Bag"
              aria-label="Open Shopping Bag"
            >
              <ShoppingBag class="w-[18px] h-[18px]" stroke-width="1.6" />
              <span
                v-if="cartStore.itemsCount > 0"
                class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-[#C29D57] text-white text-[10px] font-semibold flex items-center justify-center tabular-nums shadow border border-white"
              >
                {{ cartStore.itemsCount }}
              </span>
            </router-link>
          </div>
        </div>
      </div>

      <!-- Mobile Drawer -->
      <div
        v-if="mobileMenuOpen"
        class="lg:hidden border-t border-[#E9DDD2] bg-[#FFFCFA] px-4 py-4 space-y-1"
      >
        <router-link
          v-for="item in navLinks"
          :key="'m-' + item.to"
          :to="item.to"
          @click="mobileMenuOpen = false"
          class="block px-4 py-2.5 rounded-xl text-sm font-medium text-[#26201E] hover:bg-[#F8E6EA] transition-colors"
        >
          {{ item.label }}
        </router-link>

        <div class="pt-3 border-t border-[#E9DDD2] space-y-2">
          <router-link
            to="/#choose-pack"
            @click="mobileMenuOpen = false"
            class="block text-center py-3 rounded-full bg-[#26201E] text-white text-xs font-medium uppercase tracking-[0.12em]"
          >
            Choose Your Pack — From ₹399
          </router-link>
          <div v-if="!authStore.isAuthenticated" class="grid grid-cols-2 gap-2">
            <router-link to="/login" @click="mobileMenuOpen = false" class="text-center py-2.5 rounded-full border border-[#E2D5C7] text-xs font-medium text-[#26201E]">Sign In</router-link>
            <router-link to="/register" @click="mobileMenuOpen = false" class="text-center py-2.5 rounded-full bg-[#F8E6EA] text-xs font-medium text-[#26201E]">Join Club</router-link>
          </div>
          <template v-else>
            <router-link v-if="authStore.isAdmin" to="/admin" @click="mobileMenuOpen = false" class="block text-center py-2.5 rounded-full bg-[#F7F1EB] text-[#9E7B3B] text-xs font-semibold">Admin Dashboard</router-link>
            <button type="button" @click="handleLogout" class="w-full py-2.5 rounded-full bg-[#FCEEEE] text-[#DC5656] text-xs font-medium cursor-pointer">Sign Out</button>
          </template>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { Heart, LayoutDashboard, LogOut, Menu, ShoppingBag, User, X } from 'lucide-vue-next';
import { useAuthStore } from '@/stores/authStore';
import { useCartStore } from '@/stores/cartStore';
import { useWishlistStore } from '@/stores/wishlistStore';

const router = useRouter();
const route = useRoute();
const authStore = useAuthStore();
const cartStore = useCartStore();
const wishlistStore = useWishlistStore();

const mobileMenuOpen = ref(false);
const accountMenuOpen = ref(false);
const scrolled = ref(false);

const navLinks = [
  { label: 'Ritual', to: '/#overview' },
  { label: 'Benefits', to: '/#benefits' },
  { label: 'Actives', to: '/#ingredients' },
  { label: 'Texture', to: '/#texture' },
  { label: 'Gallery', to: '/#gallery' },
  { label: 'Shop', to: '/#choose-pack' },
  { label: 'Reviews', to: '/#reviews' },
  { label: 'FAQ', to: '/#faq' },
];

const onScroll = () => {
  scrolled.value = window.scrollY > 24;
};

const handleLogout = async () => {
  accountMenuOpen.value = false;
  mobileMenuOpen.value = false;
  await authStore.logout();
  router.push('/login');
};

onMounted(() => window.addEventListener('scroll', onScroll, { passive: true }));
onBeforeUnmount(() => window.removeEventListener('scroll', onScroll));
</script>
