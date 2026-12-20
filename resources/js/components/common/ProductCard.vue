<template>
  <article
    class="group bg-white rounded-xl border border-[#F0E4E2] overflow-hidden transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md flex flex-col"
  >
    <!-- Image area -->
    <div class="relative w-full aspect-square bg-[#FBF2F4] overflow-hidden">
      <!-- Discount Badge -->
      <span
        v-if="product.discount_percentage > 0"
        class="absolute top-3 left-3 z-10 bg-[#26201E] text-[#DFC690] text-[10px] font-semibold tracking-wide px-2.5 py-1 rounded-full tabular-nums shadow-xs"
      >
        {{ product.discount_percentage }}% OFF
      </span>

      <!-- New / Best Seller Badge -->
      <span
        v-else-if="product.is_bestseller"
        class="absolute top-3 left-3 z-10 bg-white/92 backdrop-blur-sm text-[#292323] text-[11px] font-medium px-2 py-0.5 rounded"
      >
        Best Seller
      </span>

      <!-- Hover action buttons (wishlist heart + quick view) -->
      <div class="absolute top-3 right-3 z-10 flex flex-col gap-1.5">
        <button
          type="button"
          @click.stop="toggleWishlist"
          class="w-8 h-8 rounded-full bg-white/92 backdrop-blur-sm flex items-center justify-center shadow-xs transition-colors cursor-pointer"
          :class="inWishlist ? 'text-[#C77D87]' : 'text-[#292323] hover:text-[#C77D87]'"
          :title="inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist'"
          :aria-label="inWishlist ? 'Remove from wishlist' : 'Add to wishlist'"
        >
          <Heart class="w-4 h-4" :class="inWishlist ? 'fill-[#C77D87] text-[#C77D87]' : ''" />
        </button>
        <button
          type="button"
          @click="$emit('quick-view', product)"
          aria-label="Quick view product"
          class="w-8 h-8 rounded-full bg-white/92 backdrop-blur-sm flex items-center justify-center text-[#292323] hover:text-[#C77D87] shadow-xs transition-colors cursor-pointer opacity-100 sm:opacity-0 sm:group-hover:opacity-100"
        >
          <Eye class="w-4 h-4" />
        </button>
      </div>

      <!-- Product Image with Link -->
      <router-link :to="`/product/${product.slug}`" class="block w-full h-full">
        <img
          :src="product.thumbnail || '/storage/def.png'"
          :alt="product.name"
          class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
          loading="lazy"
          @error="$event.target.src = '/storage/def.png'"
        />
      </router-link>
    </div>

    <!-- Product Info Details -->
    <div class="flex flex-col flex-1 p-4 sm:p-5">
      <div class="flex items-center gap-1.5 text-[11px] text-[#726161]">
        <span class="font-medium tracking-wide uppercase truncate max-w-[120px]">{{ product.brand?.name || 'SafeCell' }}</span>
        <span v-if="product.unit" aria-hidden="true">·</span>
        <span v-if="product.unit" class="font-medium tabular-nums">{{ product.unit }}</span>
      </div>

      <router-link :to="`/product/${product.slug}`" class="block mt-1.5">
        <h3 class="font-serif text-lg font-semibold text-[#292323] leading-snug group-hover:text-[#B26772] transition-colors line-clamp-2 min-h-[3.5rem]">
          {{ product.name }}
        </h3>
      </router-link>

      <!-- Rating -->
      <div class="mt-2">
        <RatingStars :rating="product.rating || 5.0" :count="product.reviews_count || 0" />
      </div>

      <!-- Pricing & Add to Cart -->
      <div class="mt-auto pt-3 border-t border-[#F6ECEA] flex items-center justify-between gap-3">
        <div class="flex items-baseline gap-2 tabular-nums min-w-0">
          <span class="text-base font-semibold text-[#292323] truncate">
            {{ product.formatted_final_price || ('₹' + Number(product.price).toFixed(2)) }}
          </span>
          <span
            v-if="product.discount > 0"
            class="text-xs text-[#9A8989] line-through font-normal shrink-0"
          >
            {{ product.formatted_price }}
          </span>
        </div>

        <button
          @click="addToBag"
          :disabled="adding || product.stock <= 0"
          class="inline-flex items-center justify-center gap-1.5 p-2 sm:px-4 sm:py-2 rounded-full text-xs font-medium bg-[#26201E] text-white hover:bg-[#9E7B3B] disabled:bg-[#D4C7C4] disabled:cursor-not-allowed transition-colors whitespace-nowrap shrink-0 cursor-pointer"
          :title="product.stock <= 0 ? 'Out of Stock' : 'Add to Bag'"
        >
          <ShoppingBag class="w-3.5 h-3.5" />
          <span class="hidden sm:inline">{{ adding ? '...' : (product.stock <= 0 ? 'Sold Out' : 'Add') }}</span>
        </button>
      </div>
    </div>
  </article>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import { Eye, Heart, ShoppingBag } from 'lucide-vue-next';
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

const router = useRouter();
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
  const ok = await cartStore.addToCart(props.product.id, null, 1);
  adding.value = false;
  if (ok) {
    router.push('/cart');
  }
};
</script>
