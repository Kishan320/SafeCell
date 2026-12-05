<template>
  <div class="min-h-screen flex bg-[#FFF9F7] text-[#292323]">
    <!-- Mobile Drawer Overlay -->
    <div
      v-if="mobileOpen"
      class="fixed inset-0 z-40 bg-[#292323]/40 backdrop-blur-[2px] md:hidden"
      @click="mobileOpen = false"
    />

    <!-- Admin Sidebar (white, elegant) -->
    <aside
      class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-[#F0E4E2] flex flex-col transition-transform duration-200 md:translate-x-0 md:static md:z-auto flex-shrink-0"
      :class="mobileOpen ? 'translate-x-0' : '-translate-x-full'"
    >
      <!-- Logo -->
      <div class="h-16 px-5 border-b border-[#F0E4E2] flex items-center justify-between shrink-0">
        <router-link to="/admin" class="flex flex-col leading-none">
          <span class="font-serif text-xl font-semibold tracking-wide text-[#292323]">SAFECELL</span>
          <span class="text-[11px] text-[#726161] mt-1">Admin Console</span>
        </router-link>
        <button
          type="button"
          aria-label="Close sidebar"
          class="p-1.5 rounded-lg text-[#726161] hover:bg-[#F9F2F0] md:hidden cursor-pointer"
          @click="mobileOpen = false"
        >
          <X class="w-5 h-5" />
        </button>
      </div>

      <!-- Section Label -->
      <div class="px-4 pt-4 pb-2">
        <p class="text-[11px] font-medium tracking-wide uppercase text-[#726161] px-2">Menu</p>
      </div>

      <!-- Navigation Links -->
      <nav class="flex-1 min-h-0 overflow-y-auto px-3 pb-6 space-y-0.5">
        <router-link
          v-for="item in navItems"
          :key="item.to"
          :to="item.to"
          class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
          :class="isActive(item.to)
            ? 'bg-[#FDF1F3] text-[#9F5560]'
            : 'text-[#5C4E4E] hover:bg-[#FAF5F3] hover:text-[#292323]'"
          @click="mobileOpen = false"
        >
          <component :is="item.icon" class="w-4 h-4 shrink-0" />
          <span class="truncate">{{ item.label }}</span>
        </router-link>
      </nav>

      <!-- Bottom Storefront Switcher -->
      <div class="p-4 border-t border-[#F0E4E2] space-y-1 shrink-0">
        <router-link
          to="/"
          class="flex items-center justify-center gap-2 w-full px-3 py-2 rounded-lg border border-[#E6D6D3] text-xs font-medium text-[#292323] hover:border-[#C77D87] hover:text-[#B26772] transition-colors"
        >
          <Store class="w-4 h-4" />
          View Storefront
        </router-link>
        <button
          type="button"
          @click="handleLogout"
          class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-xs font-medium text-[#DC5656] hover:bg-[#FDEFEF] transition-colors cursor-pointer"
        >
          <LogOut class="w-4 h-4" />
          Sign Out
        </button>
      </div>
    </aside>

    <!-- Admin Main Body -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Top Bar -->
      <header class="h-16 bg-white border-b border-[#F0E4E2] px-4 sm:px-6 flex items-center justify-between gap-4 sticky top-0 z-30">
        <div class="flex items-center gap-3 min-w-0">
          <button
            type="button"
            aria-label="Open navigation menu"
            class="p-2 -ml-2 rounded-lg text-[#5C4E4E] hover:bg-[#F9F2F0] md:hidden cursor-pointer"
            @click="mobileOpen = true"
          >
            <Menu class="w-5 h-5" />
          </button>
          <span class="font-serif text-lg font-semibold text-[#292323] truncate">
            SafeCell Management Console
          </span>
        </div>

        <div class="flex items-center gap-3 shrink-0">
          <form class="hidden lg:block relative w-56" @submit.prevent>
            <Search class="w-4 h-4 text-[#8B7B7B] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
            <input
              type="search"
              placeholder="Quick search..."
              class="w-full pl-9 pr-3 py-1.5 text-xs rounded-lg border border-[#E6D6D3] bg-[#FFFDFC] text-[#292323] placeholder:text-[#9A8989] focus:outline-none focus:border-[#C77D87]"
            />
          </form>

          <router-link
            to="/"
            class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium border border-[#E4D3CF] bg-white text-[#292323] hover:border-[#C77D87] hover:text-[#B26772] transition-colors"
          >
            <ExternalLink class="w-3.5 h-3.5" />
            Open Storefront
          </router-link>

          <!-- Profile Menu -->
          <div class="relative">
            <button
              type="button"
              class="flex items-center gap-2.5 pl-1.5 pr-2.5 py-1 rounded-lg border border-[#EFE1DE] hover:border-[#C77D87] transition-colors cursor-pointer"
              @click="profileOpen = !profileOpen"
            >
              <span class="w-7 h-7 rounded-md bg-[#292323] text-white text-xs font-semibold flex items-center justify-center">
                {{ (authStore.user?.name || 'Admin').charAt(0).toUpperCase() }}
              </span>
              <span class="hidden sm:flex flex-col text-left leading-tight">
                <span class="text-xs font-semibold text-[#292323] max-w-[110px] truncate">{{ authStore.user?.name || 'Admin' }}</span>
                <span class="text-[10px] text-[#726161] capitalize">Administrator</span>
              </span>
              <ChevronDown class="w-3.5 h-3.5 text-[#726161]" />
            </button>

            <div
              v-if="profileOpen"
              class="absolute right-0 mt-2 w-56 rounded-xl bg-white border border-[#F0E4E2] shadow-xl z-40 py-2"
            >
              <div class="px-4 py-2 border-b border-[#F0E4E2]">
                <p class="text-xs font-semibold text-[#292323] truncate">{{ authStore.user?.name || 'Admin' }}</p>
                <p v-if="authStore.user?.email" class="text-[11px] text-[#726161] truncate">{{ authStore.user.email }}</p>
              </div>
              <div class="px-2 pt-1.5">
                <button
                  type="button"
                  class="w-full flex items-center gap-2 px-2.5 py-1.5 text-xs rounded-md text-[#DC5656] hover:bg-[#FDEFEF] cursor-pointer"
                  @click="handleLogout"
                >
                  <LogOut class="w-3.5 h-3.5" />
                  Sign Out
                </button>
              </div>
            </div>
          </div>
        </div>
      </header>

      <!-- Content Page View -->
      <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1440px] w-full mx-auto">
        <router-view />
      </main>
    </div>

    <!-- Toast Notification for admin -->
    <ToastNotification />
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import {
  BarChart3,
  ChevronDown,
  ExternalLink,
  LayoutDashboard,
  LogOut,
  Menu,
  MessageSquare,
  Package,
  Search,
  Settings,
  ShoppingBag,
  Store,
  Tag,
  Users,
  X,
  Boxes,
  Image,
  Star,
} from 'lucide-vue-next';
import { useAuthStore } from '@/stores/authStore';
import ToastNotification from '@/components/common/ToastNotification.vue';

const router = useRouter();
const route = useRoute();

const authStore = useAuthStore();

const mobileOpen = ref(false);
const profileOpen = ref(false);

const navItems = [
  { to: '/admin', label: 'Dashboard', icon: LayoutDashboard },
  { to: '/admin/products', label: 'Products', icon: Package },
  { to: '/admin/categories', label: 'Categories', icon: Boxes },
  { to: '/admin/brands', label: 'Brands', icon: Store },
  { to: '/admin/orders', label: 'Orders', icon: ShoppingBag },
  { to: '/admin/customers', label: 'Customers', icon: Users },
  { to: '/admin/inventory', label: 'Inventory', icon: BarChart3 },
  { to: '/admin/coupons', label: 'Coupons', icon: Tag },
  { to: '/admin/banners', label: 'Banners', icon: Image },
  { to: '/admin/reviews', label: 'Reviews', icon: Star },
  { to: '/admin/settings', label: 'Site Settings', icon: Settings },
];

const isActive = (to) =>
  to === '/admin' ? route.path === '/admin' : route.path.startsWith(to);

const handleLogout = async () => {
  await authStore.logout();
  router.push('/login');
};
</script>
