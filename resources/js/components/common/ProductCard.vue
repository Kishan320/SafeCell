<template>
  <div class="group relative bg-card border border-border rounded-xl shadow-sm card-hover p-4 transition-all duration-300 hover:shadow-xl flex flex-col justify-between">

    <!-- Top Badges & Wishlist -->
    <div class="relative w-full aspect-square bg-muted rounded-lg overflow-hidden mb-4 flex items-center justify-center">
      
      <!-- Discount Badge -->
      <span
        v-if="product.discount_percentage > 0"
        class="absolute top-2.5 left-2.5 z-10 bg-secondary text-secondary-foreground text-[10px] font-bold tracking-wider px-2 py-0.5 rounded-full uppercase shadow-sm"
      >
        {{ product.discount_percentage }}% OFF
      </span>

      <!-- New / Best Seller Badge -->
      <span
        v-else-if="product.is_bestseller"
        class="absolute top-2.5 left-2.5 z-10 bg-primary text-primary-foreground text-[10px] font-bold tracking-wider px-2 py-0.5 rounded-full uppercase shadow-sm"
      >
        Best Seller
      </span>

      <!-- Wishlist Heart Button -->
      <button
        @click.stop="toggleWishlist"
        class="absolute top-2.5 right-2.5 z-10 p-2 rounded-full bg-card/90 backdrop-blur-sm shadow hover:scale-110 transition-transform"
        :title="inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist'"
      >
        <svg
          class="w-4 h-4 transition-colors"
          :class="inWishlist ? 'text-danger fill-current' : 'text-muted-foreground hover:text-foreground'"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
        >
          <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
        </svg>
      </button>

      <!-- Product Image with Link -->
      <router-link :to="`/product/${product.slug}`" class="w-full h-full flex items-center justify-center p-3">
        <img
          :src="product.thumbnail || '/storage/def.png'"
          :alt="product.name"
          class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-500"
          loading="lazy"
          @error="$event.target.src = '/storage/def.png'"
        />
      </router-link>

      <!-- Quick View Hover Button -->
      <button
        @click="$emit('quick-view', product)"
        class="absolute bottom-3 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-all duration-300 bg-card/95 text-foreground text-xs font-semibold px-4 py-2 rounded-lg shadow-lg hover:bg-primary hover:text-primary-foreground whitespace-nowrap"
      >
        Quick View
      </button>
    </div>

    <!-- Product Info Details -->
    <div class="flex flex-col flex-1">
      <div class="flex items-center justify-between text-[11px] text-muted-foreground mb-1">
        <span class="uppercase tracking-wider font-medium truncate max-w-[120px]">{{ product.brand?.name || 'SafeCell' }}</span>
        <span v-if="product.unit" class="text-muted-foreground font-medium">{{ product.unit }}</span>
      </div>

      <router-link :to="`/product/${product.slug}`" class="block">
        <h3 class="text-sm sm:text-base font-semibold text-foreground group-hover:text-primary transition-colors line-clamp-2 leading-snug min-h-[2.5rem]">
          {{ product.name }}
        </h3>
      </router-link>

      <!-- Rating -->
      <div class="mt-2 mb-3">
        <RatingStars :rating="product.rating || 5.0" :count="product.reviews_count || 0" />
      </div>

      <!-- Pricing & Add to Cart -->
      <div class="mt-auto pt-2 border-t border-border flex items-center justify-between">
        <div class="flex items-baseline space-x-1.5">
          <span class="text-base sm:text-lg font-bold text-foreground">
            {{ product.formatted_final_price || ('₹' + Number(product.price).toFixed(2)) }}
          </span>
          <span
            v-if="product.discount > 0"
            class="text-xs text-muted-foreground line-through font-normal"
          >
            {{ product.formatted_price }}
          </span>
        </div>

        <button
          @click="addToBag"
          :disabled="adding || product.stock <= 0"
          class="p-2 sm:px-3 sm:py-2 rounded-lg bg-primary text-primary-foreground hover:bg-primary/90 transition-colors disabled:bg-muted disabled:text-muted-foreground disabled:cursor-not-allowed flex items-center space-x-1 text-xs font-semibold"
          :title="product.stock <= 0 ? 'Out of Stock' : 'Add to Bag'"
        >
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          <span class="hidden sm:inline">{{ adding ? '...' : (product.stock <= 0 ? 'Sold Out' : 'Add') }}</span>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import RatingStars from './RatingStars.vue';
import { useCartStore } from '@/stores/cartStore';
import { useWishlistStore } from '@/stores/wishlistStore';

const props = defineProps({
  product: {
    type: Object,
    required: true,
  },
});

defineEmits(['quick-view']);

const cartStore = useCartStore();
const wishlistStore = useWishlistStore();
const adding = ref(false);

const inWishlist = computed(() => {
  return wishlistStore.isInWishlist(props.product.id);
});

const toggleWishlist = () => {
  wishlistStore.toggleWishlist(props.product);
};

const addToBag = async () => {
  adding.value = true;
  await cartStore.addToCart(props.product.id, null, 1);
  adding.value = false;
};
</script>
