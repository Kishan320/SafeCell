<template>
  <div id="top" class="min-h-screen flex flex-col bg-[#FFF9F7] text-[#292323]">
    <!-- Announcement Topbar -->
    <AnnouncementBar />

    <!-- Sticky Navigation -->
    <Navbar />

    <!-- Main Content View -->
    <main class="flex-1">
      <router-view v-slot="{ Component }">
        <transition name="fade" mode="out-in">
          <component :is="Component" @open-quick-view="handleOpenQuickView" />
        </transition>
      </router-view>
    </main>

    <!-- Global Cart Drawer -->
    <CartDrawer />

    <!-- Quick View Modal -->
    <QuickViewModal
      v-if="quickViewProduct"
      :product="quickViewProduct"
      @close="quickViewProduct = null"
    />

    <!-- Toast Notifications -->
    <ToastNotification />

    <!-- Premium Footer -->
    <Footer />
  </div>
</template>

<script setup>
import { ref } from 'vue';
import AnnouncementBar from '@/components/common/AnnouncementBar.vue';
import Navbar from '@/components/common/Navbar.vue';
import Footer from '@/components/common/Footer.vue';
import CartDrawer from '@/components/common/CartDrawer.vue';
import QuickViewModal from '@/components/common/QuickViewModal.vue';
import ToastNotification from '@/components/common/ToastNotification.vue';

const quickViewProduct = ref(null);

const handleOpenQuickView = (product) => {
  quickViewProduct.value = product;
};
</script>
