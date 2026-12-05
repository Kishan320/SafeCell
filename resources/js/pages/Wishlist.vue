<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    <!-- Page Header -->
    <div class="pb-6 mb-8 border-b border-[#F0E4E2]">
      <p class="text-[11px] font-medium tracking-[0.14em] uppercase text-[#AD626D]">Saved For Later</p>
      <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] mt-1">
        Your Skincare Wishlist
      </h1>
      <p class="text-sm text-[#726161] mt-1">
        Saved cellular formulations to consider for your next beauty ritual.
      </p>
    </div>

    <!-- Empty State -->
    <div
      v-if="wishlistStore.items.length === 0"
      class="rounded-xl border border-dashed border-[#E6D6D3] bg-white py-14 px-6 text-center"
    >
      <div class="w-12 h-12 rounded-full bg-[#F9F2F0] text-[#C77D87] flex items-center justify-center mx-auto mb-4">
        <Heart class="w-6 h-6" />
      </div>
      <h2 class="font-serif text-2xl font-semibold text-[#292323]">Your wishlist is empty</h2>
      <p class="text-sm text-[#726161] mt-2 max-w-sm mx-auto">
        Click the heart icon on any product to save it to your personal routine wishlist.
      </p>
      <router-link
        to="/shop"
        class="mt-6 inline-block px-5 py-2.5 rounded-lg text-sm font-medium bg-[#292323] text-white hover:bg-[#3F3636] transition-colors"
      >
        Discover Formulations →
      </router-link>
    </div>

    <!-- Wishlist Products Grid -->
    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
      <ProductCard
        v-for="product in wishlistStore.items"
        :key="product.id"
        :product="product"
        @quick-view="$emit('open-quick-view', $event)"
      />
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { Heart } from 'lucide-vue-next';
import ProductCard from '@/components/common/ProductCard.vue';
import { useWishlistStore } from '@/stores/wishlistStore';

defineEmits(['open-quick-view']);

const wishlistStore = useWishlistStore();

onMounted(() => {
  wishlistStore.fetchWishlist();
});
</script>
