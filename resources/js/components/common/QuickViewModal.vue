<template>
  <div v-if="product" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 sm:p-6">
    <!-- Backdrop -->
    <div
      @click="$emit('close')"
      class="fixed inset-0 bg-[#292323]/45 backdrop-blur-[2px] transition-opacity"
    ></div>

    <!-- Modal Box -->
    <div
      class="relative bg-white rounded-2xl border border-[#F0E4E2] shadow-2xl max-w-2xl w-full z-10 max-h-[90vh] overflow-y-auto"
    >
      <!-- Header -->
      <div class="flex items-start justify-between gap-4 px-6 sm:px-8 pt-6 sm:pt-8">
        <div class="min-w-0">
          <span class="block text-[11px] font-medium tracking-wide uppercase text-[#726161] truncate">
            {{ product.brand?.name || 'SafeCell' }}<template v-if="product.unit"> · {{ product.unit }}</template>
          </span>
          <h2 class="font-serif text-2xl font-semibold text-[#292323] leading-tight mt-1">
            {{ product.name }}
          </h2>
        </div>
        <button
          @click="$emit('close')"
          aria-label="Close modal"
          class="p-2 -mr-2 rounded-lg text-[#726161] hover:text-[#292323] hover:bg-[#F9F2F0] transition-colors cursor-pointer shrink-0"
        >
          <X class="w-5 h-5" />
        </button>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 px-6 sm:px-8 py-6 sm:py-7">
        <!-- Image -->
        <div class="aspect-square bg-[#FDF3F6] rounded-xl border border-[#E8CDD7] overflow-hidden flex items-center justify-center">
          <img
            :src="product.thumbnail || '/storage/def.png'"
            :alt="product.name"
            class="w-full h-full object-cover"
          />
        </div>

        <!-- Details -->
        <div>
          <div class="flex items-center gap-2 text-xs text-[#726161]">
            <RatingStars :rating="product.rating || 5.0" :count="product.reviews_count || 0" />
          </div>

          <div class="flex items-baseline gap-2.5 tabular-nums mt-3">
            <span class="text-2xl font-semibold text-[#292323]">
              {{ product.formatted_final_price || ('₹' + Number(product.price).toFixed(2)) }}
            </span>
            <span v-if="product.discount > 0" class="text-sm text-[#9A8989] line-through">
              {{ product.formatted_price }}
            </span>
            <span
              v-if="product.discount_percentage > 0"
              class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#EAF6F1] text-[#26966F] text-[11px] font-medium"
            >
              Save {{ product.discount_percentage }}%
            </span>
          </div>

          <p class="text-sm text-[#5C4E4E] leading-relaxed line-clamp-3 mt-3">
            {{ product.short_description || product.description }}
          </p>

          <!-- Skin type & Step Tags -->
          <div class="flex flex-wrap gap-2 mt-4 text-[11px]">
            <span
              v-if="product.skin_type"
              class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#F9F2F0] text-[#726161] font-medium"
            >
              Skin: {{ product.skin_type }}
            </span>
            <span
              v-if="product.routine_step"
              class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#F9F2F0] text-[#726161] font-medium"
            >
              Step: {{ product.routine_step }}
            </span>
          </div>

          <!-- Add to Bag Action -->
          <div class="flex items-center gap-2.5 mt-6 pt-4 border-t border-[#F6ECEA]">
            <div class="flex items-center rounded-lg border border-[#E4D3CF] bg-white overflow-hidden shrink-0">
              <button
                @click="qty = Math.max(1, qty - 1)"
                aria-label="Decrease quantity"
                class="px-3 py-2 text-xs font-medium text-[#726161] hover:bg-[#F9F2F0] transition-colors cursor-pointer"
              >
                −
              </button>
              <span class="px-3 text-xs font-semibold text-[#292323] tabular-nums">{{ qty }}</span>
              <button
                @click="qty++"
                aria-label="Increase quantity"
                class="px-3 py-2 text-xs font-medium text-[#726161] hover:bg-[#F9F2F0] transition-colors cursor-pointer"
              >
                +
              </button>
            </div>

            <button
              @click="addToBag"
              :disabled="adding || product.stock <= 0"
              class="flex-1 py-2.5 px-5 rounded-lg text-sm font-medium bg-[#292323] text-white hover:bg-[#3F3636] transition-colors cursor-pointer disabled:bg-[#D4C7C4] disabled:cursor-not-allowed inline-flex items-center justify-center gap-2 whitespace-nowrap"
            >
              <ShoppingBag class="w-4 h-4" />
              {{ adding ? 'Adding...' : (product.stock <= 0 ? 'Out of Stock' : 'Add to Bag') }}
            </button>
          </div>

          <router-link
            :to="`/product/${product.slug}`"
            @click="$emit('close')"
            class="block text-center text-xs font-medium text-[#9F5560] hover:underline mt-4"
          >
            View Full Formula & Clinical Trials →
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { ShoppingBag, X } from 'lucide-vue-next';
import RatingStars from './RatingStars.vue';
import { useCartStore } from '@/stores/cartStore';

const props = defineProps({
  product: {
    type: Object,
    default: null,
  },
});

const emit = defineEmits(['close']);

const router = useRouter();
const cartStore = useCartStore();
const qty = ref(1);
const adding = ref(false);

const addToBag = async () => {
  if (!props.product) return;
  adding.value = true;
  const ok = await cartStore.addToCart(props.product.id, null, qty.value);
  adding.value = false;
  emit('close');
  if (ok) {
    router.push('/cart');
  }
};
</script>
