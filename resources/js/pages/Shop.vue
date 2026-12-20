<template>
  <div class="bg-[#FFFCFA] min-h-screen">
    <!-- Luxury Header -->
    <section class="bg-gradient-to-br from-[#FBF2F4] via-white to-[#F6F0E9] border-b border-[#EFE6DD] py-14 lg:py-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-[#7C6E68] mb-4 font-medium" aria-label="Breadcrumb">
          <router-link to="/" class="hover:text-[#9E7B3B]">Home</router-link>
          <span>/</span>
          <span class="text-[#26201E] font-semibold">Body Lotion Packs</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
          <div class="space-y-2 max-w-2xl">
            <p class="text-[11px] font-semibold uppercase tracking-[0.26em] text-[#9E7B3B]">
              Signature Formula • Three Value Editions
            </p>
            <h1 class="font-serif text-4xl sm:text-5xl font-medium text-[#26201E]">
              SafeCell Body Lotion Packs
            </h1>
            <p class="text-sm sm:text-base text-[#594D48]">
              1 Pack (300 ml), 2 Packs (600 ml), or 3 Packs (900 ml). Lightweight, non-greasy 48H hydration with 2% Niacinamide &amp; Avocado Oil.
            </p>
          </div>
          <div class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white border border-[#E6D6B0] text-xs font-medium text-[#26201E] shrink-0">
            <Truck class="w-4 h-4 text-[#C29D57]" />
            <span>Free Express Delivery on All Packs</span>
          </div>
        </div>
      </div>
    </section>

    <!-- 3 Packs Grid -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
      <div v-if="productStore.loading" class="text-center py-20">
        <div class="w-10 h-10 border-2 border-[#E9DDD2] border-t-[#C29D57] rounded-full animate-spin mx-auto mb-3"></div>
        <p class="text-xs text-[#7C6E68] font-medium">Loading SafeCell pack options...</p>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
        <ProductCard
          v-for="product in orderedProducts"
          :key="product.id"
          :product="product"
          @quick-view="$emit('open-quick-view', $event)"
        />
      </div>

      <!-- Comparison Table -->
      <div class="mt-14 bg-white rounded-[1.75rem] border border-[#E9DDD2] overflow-hidden shadow-[0_12px_36px_rgba(38,32,30,0.04)]">
        <div class="px-6 py-5 border-b border-[#EFE6DD] flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-[#FBF8F5]">
          <div>
            <h2 class="font-serif text-2xl font-medium text-[#26201E]">Compare Pack Value</h2>
            <p class="text-xs text-[#7C6E68]">Every bottle contains 300 ml of dermatologist-tested SafeCell Body Lotion.</p>
          </div>
          <router-link to="/#ingredients" class="text-xs font-semibold text-[#9E7B3B] hover:underline">
            Explore 5 Key Actives →
          </router-link>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs sm:text-sm border-collapse">
            <thead>
              <tr class="bg-[#FFFCFA] text-[#594D48] border-b border-[#EFE6DD]">
                <th class="p-4 font-semibold">Pack Option</th>
                <th class="p-4 font-semibold text-center">Volume</th>
                <th class="p-4 font-semibold text-center">MRP</th>
                <th class="p-4 font-semibold text-center">Price</th>
                <th class="p-4 font-semibold text-center">With SAFECELL10</th>
                <th class="p-4 font-semibold text-center">Per 100 ml</th>
                <th class="p-4 font-semibold text-center">Savings</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#EFE6DD] tabular-nums">
              <tr v-for="row in comparisonRows" :key="row.slug" :class="row.popular ? 'bg-[#FBF2F4]/60' : ''">
                <td class="p-4 font-semibold text-[#26201E]">
                  <router-link :to="`/product/${row.slug}`" class="hover:text-[#9E7B3B] inline-flex items-center gap-2">
                    {{ row.label }}
                    <span
                      v-if="row.badge"
                      class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wide"
                      :class="row.popular ? 'bg-[#F8E6EA] text-[#8E5161]' : 'bg-[#26201E] text-[#DFC690]'"
                    >
                      {{ row.badge }}
                    </span>
                  </router-link>
                </td>
                <td class="p-4 text-center text-[#594D48]">{{ row.volume }}</td>
                <td class="p-4 text-center text-[#9D8E86] line-through">₹{{ row.mrp }}</td>
                <td class="p-4 text-center font-bold text-[#26201E]">₹{{ row.price }}</td>
                <td class="p-4 text-center font-semibold text-[#9E7B3B]">₹{{ row.coupon }}</td>
                <td class="p-4 text-center text-[#594D48]">₹{{ row.per100 }}</td>
                <td class="p-4 text-center font-semibold text-[#26966F]">{{ row.save }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="mt-10 text-center">
        <router-link
          to="/"
          class="inline-flex items-center gap-2 px-7 py-3 rounded-full bg-white border border-[#DECFC2] text-xs font-semibold uppercase tracking-[0.12em] text-[#26201E] hover:border-[#C29D57] hover:text-[#9E7B3B] transition"
        >
          ← Back to Full Product Story &amp; Gallery
        </router-link>
      </div>
    </section>
  </div>
</template>

<script setup>
import { computed, onMounted } from 'vue';
import { Truck } from 'lucide-vue-next';
import ProductCard from '@/components/common/ProductCard.vue';
import { useProductStore } from '@/stores/productStore';

defineEmits(['open-quick-view']);

const productStore = useProductStore();

const orderedProducts = computed(() =>
  [...productStore.products].sort((a, b) => Number(a.final_price || a.price) - Number(b.final_price || b.price))
);

const comparisonRows = [
  { slug: 'safecell-body-lotion-pack-of-1', label: '1 Pack', volume: '300 ml', mrp: '620', price: '399', coupon: '359.10', per100: '133', save: '₹221 (36% OFF)', popular: false, badge: '' },
  { slug: 'safecell-body-lotion-pack-of-2', label: '2 Packs', volume: '600 ml', mrp: '1,240', price: '612', coupon: '550.80', per100: '102', save: '₹628 (51% OFF)', popular: true, badge: 'Popular' },
  { slug: 'safecell-body-lotion-pack-of-3', label: '3 Packs', volume: '900 ml', mrp: '1,860', price: '799', coupon: '719.10', per100: '88.78', save: '₹1,061 (57% OFF)', popular: false, badge: 'Best Value' },
];

onMounted(() => {
  productStore.fetchProducts({ sort: 'price_asc', per_page: 12 });
});
</script>
