<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
      <h1 class="text-2xl font-bold text-foreground">
        Your Skincare Wishlist
      </h1>
      <p class="text-xs sm:text-sm text-muted-foreground mt-1">
        Saved cellular formulations to consider for your next beauty ritual.
      </p>
    </div>

    <!-- Empty State -->
    <div v-if="wishlistStore.items.length === 0" class="text-center py-20 bg-card rounded-xl border border-border p-8 shadow-xs">
      <div class="w-16 h-16 rounded-full bg-danger-bg text-danger flex items-center justify-center mx-auto text-2xl mb-4">
        ♡
      </div>
      <h2 class="text-lg font-bold text-foreground">Your wishlist is empty</h2>
      <p class="text-xs text-muted-foreground mt-1 max-w-sm mx-auto">
        Click the heart icon on any product to save it to your personal routine wishlist.
      </p>
      <router-link
        to="/shop"
        class="mt-6 inline-block px-8 py-3 rounded-lg bg-primary text-primary-foreground text-xs font-semibold hover:bg-primary/90 transition"
      >
        Discover Formulations →
      </router-link>
    </div>

    <!-- Wishlist Products Grid -->
    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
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
import ProductCard from '@/components/common/ProductCard.vue';
import { useWishlistStore } from '@/stores/wishlistStore';

defineEmits(['open-quick-view']);

const wishlistStore = useWishlistStore();

onMounted(() => {
  wishlistStore.fetchWishlist();
});
</script>
