<template>
  <div v-if="product" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4">
    <!-- Backdrop -->
    <div @click="$emit('close')" class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity"></div>

    <!-- Modal Box -->
    <div class="relative bg-card rounded-xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl z-10 overflow-hidden border border-border">
      <button
        @click="$emit('close')"
        class="absolute top-4 right-4 p-2 text-muted-foreground hover:text-foreground transition rounded-full hover:bg-muted"
      >
        ✕
      </button>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-center">
        <!-- Image -->
        <div class="aspect-square bg-muted rounded-xl flex items-center justify-center p-6 border border-border">
          <img
            :src="product.thumbnail || '/storage/def.png'"
            :alt="product.name"
            class="max-h-full max-w-full object-contain"
          />
        </div>

        <!-- Details -->
        <div>
          <span class="text-[11px] uppercase tracking-widest font-semibold text-muted-foreground">
            {{ product.brand?.name || 'SafeCell' }} • {{ product.unit }}
          </span>
          <h2 class="text-xl sm:text-2xl font-bold text-foreground mt-1 leading-snug">
            {{ product.name }}
          </h2>

          <div class="flex items-center space-x-2 my-2">
            <RatingStars :rating="product.rating || 5.0" :count="product.reviews_count || 0" />
          </div>

          <div class="flex items-baseline space-x-2 my-3">
            <span class="text-2xl font-bold text-foreground">
              {{ product.formatted_final_price || ('₹' + Number(product.price).toFixed(2)) }}
            </span>
            <span v-if="product.discount > 0" class="text-sm text-muted-foreground line-through">
              {{ product.formatted_price }}
            </span>
            <span v-if="product.discount_percentage > 0" class="px-2 py-0.5 rounded-full bg-secondary text-secondary-foreground text-[10px] font-bold">
              SAVE {{ product.discount_percentage }}%
            </span>
          </div>

          <p class="text-xs text-muted-foreground line-clamp-3 leading-relaxed mb-4">
            {{ product.short_description || product.description }}
          </p>

          <!-- Skin type & Step Tags -->
          <div class="flex flex-wrap gap-2 mb-6 text-[11px]">
            <span v-if="product.skin_type" class="px-2.5 py-1 rounded-md bg-muted text-foreground border border-border">
              Skin: {{ product.skin_type }}
            </span>
            <span v-if="product.routine_step" class="px-2.5 py-1 rounded-md bg-muted text-foreground border border-border">
              Step: {{ product.routine_step }}
            </span>
          </div>

          <!-- Add to Bag Action -->
          <div class="flex items-center space-x-3">
            <div class="flex items-center border border-border rounded-lg overflow-hidden bg-muted">
              <button
                @click="qty = Math.max(1, qty - 1)"
                class="px-3 py-2 text-xs text-muted-foreground hover:bg-border"
              >
                -
              </button>
              <span class="px-3 text-xs font-semibold text-foreground">{{ qty }}</span>
              <button
                @click="qty++"
                class="px-3 py-2 text-xs text-muted-foreground hover:bg-border"
              >
                +
              </button>
            </div>

            <button
              @click="addToBag"
              :disabled="adding || product.stock <= 0"
              class="flex-1 py-3 px-6 rounded-lg bg-primary text-primary-foreground font-semibold text-xs hover:bg-primary/90 transition shadow-md disabled:bg-muted disabled:text-muted-foreground"
            >
              {{ adding ? 'Adding...' : (product.stock <= 0 ? 'Out of Stock' : 'Add to Bag') }}
            </button>
          </div>

          <router-link
            :to="`/product/${product.slug}`"
            @click="$emit('close')"
            class="block text-center text-xs text-muted-foreground hover:text-foreground underline mt-4 font-medium"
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
import RatingStars from './RatingStars.vue';
import { useCartStore } from '@/stores/cartStore';

const props = defineProps({
  product: {
    type: Object,
    default: null,
  },
});

const emit = defineEmits(['close']);

const cartStore = useCartStore();
const qty = ref(1);
const adding = ref(false);

const addToBag = async () => {
  if (!props.product) return;
  adding.value = true;
  await cartStore.addToCart(props.product.id, null, qty.value);
  adding.value = false;
  emit('close');
};
</script>
