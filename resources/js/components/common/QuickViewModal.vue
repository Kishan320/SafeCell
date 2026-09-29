<template>
  <div v-if="product" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4">
    <!-- Backdrop -->
    <div @click="$emit('close')" class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity"></div>

    <!-- Modal Box -->
    <div class="relative bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl z-10 overflow-hidden border border-stone-200">
      <button
        @click="$emit('close')"
        class="absolute top-4 right-4 p-2 text-stone-400 hover:text-stone-800 transition rounded-full hover:bg-stone-100"
      >
        ✕
      </button>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-center">
        <!-- Image -->
        <div class="aspect-square bg-[#FAF7F2] rounded-2xl flex items-center justify-center p-6 border border-stone-100">
          <img
            :src="product.thumbnail || '/storage/def.png'"
            :alt="product.name"
            class="max-h-full max-w-full object-contain"
          />
        </div>

        <!-- Details -->
        <div>
          <span class="text-[11px] uppercase tracking-widest font-semibold text-stone-600">
            {{ product.brand?.name || 'SafeCell' }} • {{ product.unit }}
          </span>
          <h2 class="font-serif text-xl sm:text-2xl font-bold text-stone-900 mt-1 leading-snug">
            {{ product.name }}
          </h2>

          <div class="flex items-center space-x-2 my-2">
            <RatingStars :rating="product.rating || 5.0" :count="product.reviews_count || 0" />
          </div>

          <div class="flex items-baseline space-x-2 my-3">
            <span class="text-2xl font-bold text-stone-900">
              {{ product.formatted_final_price || ('₹' + Number(product.price).toFixed(2)) }}
            </span>
            <span v-if="product.discount > 0" class="text-sm text-stone-600 line-through">
              {{ product.formatted_price }}
            </span>
            <span v-if="product.discount_percentage > 0" class="px-2 py-0.5 rounded-full bg-[#EBC8C5] text-stone-900 text-[10px] font-bold">
              SAVE {{ product.discount_percentage }}%
            </span>
          </div>

          <p class="text-xs text-stone-600 line-clamp-3 leading-relaxed mb-4">
            {{ product.short_description || product.description }}
          </p>

          <!-- Skin type & Step Tags -->
          <div class="flex flex-wrap gap-2 mb-6 text-[11px]">
            <span v-if="product.skin_type" class="px-2.5 py-1 rounded-md bg-[#FAF7F2] text-stone-700 border border-stone-200">
              Skin: {{ product.skin_type }}
            </span>
            <span v-if="product.routine_step" class="px-2.5 py-1 rounded-md bg-[#FAF7F2] text-stone-700 border border-stone-200">
              Step: {{ product.routine_step }}
            </span>
          </div>

          <!-- Add to Bag Action -->
          <div class="flex items-center space-x-3">
            <div class="flex items-center border border-stone-200 rounded-full overflow-hidden bg-stone-50">
              <button
                @click="qty = Math.max(1, qty - 1)"
                class="px-3 py-2 text-xs text-stone-600 hover:bg-stone-200"
              >
                -
              </button>
              <span class="px-3 text-xs font-semibold text-stone-800">{{ qty }}</span>
              <button
                @click="qty++"
                class="px-3 py-2 text-xs text-stone-600 hover:bg-stone-200"
              >
                +
              </button>
            </div>

            <button
              @click="addToBag"
              :disabled="adding || product.stock <= 0"
              class="flex-1 py-3 px-6 rounded-full bg-stone-900 text-white font-semibold text-xs hover:bg-black transition shadow-md disabled:bg-stone-300"
            >
              {{ adding ? 'Adding...' : (product.stock <= 0 ? 'Out of Stock' : 'Add to Bag') }}
            </button>
          </div>

          <router-link
            :to="`/product/${product.slug}`"
            @click="$emit('close')"
            class="block text-center text-xs text-stone-500 hover:text-stone-900 underline mt-4 font-medium"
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
