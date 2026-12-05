<template>
  <div>
    <!-- 1. Hero Campaign Split -->
    <section class="bg-white border-b border-[#F0E4E2] overflow-hidden">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
          <!-- Hero Text -->
          <div class="lg:col-span-7 space-y-6 z-10">
            <p class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#FDF5F3] border border-[#F0E4E2]">
              <span class="w-1.5 h-1.5 rounded-full bg-[#C77D87]"></span>
              <span class="text-[11px] font-medium tracking-[0.18em] uppercase text-[#AD626D]">Dermatological Innovation</span>
            </p>

            <h1 class="font-serif text-4xl sm:text-5xl lg:text-[3.5rem] font-semibold text-[#292323] leading-[1.08] tracking-tight">
              Your Skin. <br />
              <span class="font-normal text-[#726161]">Your Confidence.</span> <br />
              Your Everyday Ritual.
            </h1>

            <p class="text-base text-[#5C4E4E] max-w-xl leading-relaxed">
              Biomimetic formulas engineered with multi-peptides, pure ceramides, and clinical antioxidants to restore your skin barrier at the cellular foundation.
            </p>

            <div class="pt-1 flex flex-col sm:flex-row gap-3 sm:items-center">
              <router-link
                to="/shop"
                class="inline-flex items-center justify-center px-7 py-3 rounded-lg bg-[#292323] text-white font-medium text-sm hover:bg-[#3F3636] transition-colors text-center"
              >
                Explore Formulations →
              </router-link>
              <router-link
                to="/shop?category=skincare-essentials"
                class="inline-flex items-center justify-center px-7 py-3 rounded-lg bg-white border border-[#E4D3CF] text-[#292323] font-medium text-sm hover:border-[#C77D87] hover:text-[#B26772] transition-colors text-center"
              >
                Discover The Routine Kit
              </router-link>
            </div>

            <!-- Mini trust counters -->
            <div class="pt-5 border-t border-[#F0E4E2] flex flex-wrap items-center gap-x-8 gap-y-3 text-xs text-[#726161]">
              <div>
                <p class="text-2xl font-semibold font-serif text-[#292323] tabular-nums">98%</p>
                <p class="mt-0.5">Barrier recovery in 7 days</p>
              </div>
              <div class="w-px h-8 bg-[#F0E4E2]"></div>
              <div>
                <p class="text-2xl font-semibold font-serif text-[#292323] tabular-nums">100%</p>
                <p class="mt-0.5">Clean &amp; dermatologically tested</p>
              </div>
              <div class="w-px h-8 bg-[#F0E4E2]"></div>
              <div>
                <p class="text-2xl font-semibold font-serif text-[#292323] tabular-nums">4.9★</p>
                <p class="mt-0.5">Over 10,000+ happy rituals</p>
              </div>
            </div>
          </div>

          <!-- Hero Image -->
          <div class="lg:col-span-5 relative flex justify-center">
            <div class="relative w-full max-w-md aspect-[4/5] rounded-2xl overflow-hidden border border-[#F0E4E2] bg-[#F7EEEB] flex items-center justify-center">
              <img
                src="/storage/product/serum-prod-1.png"
                alt="Cellular Barrier Recovery Serum"
                class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
              />
              <!-- Floating badge -->
              <div class="absolute bottom-6 left-6 right-6 bg-white/95 backdrop-blur-md p-4 rounded-xl shadow-lg border border-[#F0E4E2] flex items-center justify-between gap-3">
                <div class="min-w-0">
                  <p class="text-[10px] uppercase tracking-[0.14em] font-medium text-[#AD626D]">Star Innovation</p>
                  <p class="text-sm font-semibold text-[#292323] truncate">Cellular Barrier Recovery Serum</p>
                  <p class="text-xs text-[#726161] tabular-nums">₹1,104.15 • 5 Ceramides</p>
                </div>
                <router-link
                  to="/product/safecell-cellular-barrier-recovery-serum"
                  class="w-9 h-9 shrink-0 rounded-lg bg-[#C77D87] text-white flex items-center justify-center text-sm font-semibold hover:bg-[#B26772] transition-colors"
                >
                  →
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. Trust Pillars Strip -->
    <section class="bg-[#FFF9F7] border-b border-[#F0E4E2] py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 md:grid-cols-4 gap-5">
        <div class="flex items-center justify-center gap-3">
          <span class="w-10 h-10 shrink-0 rounded-lg bg-[#FDF5F3] border border-[#F0E4E2] flex items-center justify-center text-[#C77D87]">
            <FlaskConical class="w-5 h-5" />
          </span>
          <div class="text-left">
            <p class="text-xs font-semibold text-[#292323]">Clinical Actives</p>
            <p class="text-[11px] text-[#726161]">Proven peptides &amp; vitamins</p>
          </div>
        </div>
        <div class="flex items-center justify-center gap-3">
          <span class="w-10 h-10 shrink-0 rounded-lg bg-[#FDF5F3] border border-[#F0E4E2] flex items-center justify-center text-[#C77D87]">
            <Leaf class="w-5 h-5" />
          </span>
          <div class="text-left">
            <p class="text-xs font-semibold text-[#292323]">Biomimetic Pure</p>
            <p class="text-[11px] text-[#726161]">Non-comedogenic &amp; gentle</p>
          </div>
        </div>
        <div class="flex items-center justify-center gap-3">
          <span class="w-10 h-10 shrink-0 rounded-lg bg-[#FDF5F3] border border-[#F0E4E2] flex items-center justify-center text-[#C77D87]">
            <Truck class="w-5 h-5" />
          </span>
          <div class="text-left">
            <p class="text-xs font-semibold text-[#292323]">Free Express Delivery</p>
            <p class="text-[11px] text-[#726161]">On all orders above ₹499</p>
          </div>
        </div>
        <div class="flex items-center justify-center gap-3">
          <span class="w-10 h-10 shrink-0 rounded-lg bg-[#FDF5F3] border border-[#F0E4E2] flex items-center justify-center text-[#C77D87]">
            <ShieldCheck class="w-5 h-5" />
          </span>
          <div class="text-left">
            <p class="text-xs font-semibold text-[#292323]">Cash on Delivery</p>
            <p class="text-[11px] text-[#726161]">Pay safely at your door</p>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. Shop by Category -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
          <p class="text-[11px] font-medium tracking-[0.14em] uppercase text-[#AD626D]">Curated Formulas</p>
          <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] mt-1">Shop by Category</h2>
        </div>
        <router-link to="/shop" class="text-sm font-medium text-[#AD626D] hover:underline inline-flex items-center">
          View All Formulas →
        </router-link>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-5">
        <router-link
          v-for="cat in categoryStore.categories.slice(0, 6)"
          :key="cat.id"
          :to="`/shop?category=${cat.slug}`"
          class="group bg-white rounded-xl p-4 text-center border border-[#F0E4E2] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-[#C77D87] flex flex-col items-center"
        >
          <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-[#F9F2F0] flex items-center justify-center p-3 mb-3 group-hover:scale-105 transition-transform duration-300">
            <img
              :src="cat.image || '/storage/def.png'"
              :alt="cat.name"
              class="max-h-full max-w-full object-contain"
            />
          </div>
          <h3 class="font-serif text-base font-semibold text-[#292323] group-hover:text-[#AD626D] transition-colors">
            {{ cat.name }}
          </h3>
          <p class="text-[11px] text-[#726161] mt-0.5 tabular-nums">
            {{ cat.products_count || 0 }} formulas
          </p>
        </router-link>
      </div>
    </section>

    <!-- 4. Best Sellers Section -->
    <section class="bg-white border-y border-[#F0E4E2] py-14">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
          <div>
            <p class="text-[11px] font-medium tracking-[0.14em] uppercase text-[#AD626D]">Customer Favorites</p>
            <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] mt-1">Best Selling Rituals</h2>
          </div>
          <router-link to="/shop?sort=popular" class="text-sm font-medium text-[#AD626D] hover:underline inline-flex items-center">
            Browse All Best Sellers →
          </router-link>
        </div>

        <div v-if="productStore.bestSellers.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <ProductCard
            v-for="product in productStore.bestSellers.slice(0, 4)"
            :key="product.id"
            :product="product"
            @quick-view="$emit('open-quick-view', $event)"
          />
        </div>

        <div v-else class="text-center py-12 text-[#726161] text-sm">
          Loading best seller formulations...
        </div>
      </div>
    </section>

    <!-- 5. Editorial Brand Story -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
      <div class="rounded-2xl bg-[#292323] text-white overflow-hidden grid grid-cols-1 lg:grid-cols-12 shadow-xl">
        <div class="lg:col-span-7 p-8 sm:p-12 lg:p-16 flex flex-col justify-center space-y-6">
          <p class="text-[11px] font-medium tracking-[0.16em] uppercase text-[#E8BFC3]">The SafeCell Philosophy</p>
          <h2 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-semibold leading-tight">
            Skincare rooted in <br />cellular barrier defense.
          </h2>
          <p class="text-[#D6C7C4] text-sm sm:text-base leading-relaxed max-w-xl">
            Most modern skincare overwhelms the skin with harsh acids and synthetic fragrances. SafeCell was created on a single uncompromising standard: formulate biomimetic active lipids that mirror your skin’s biological lipid bilayer.
          </p>
          <div class="grid grid-cols-2 gap-6 pt-2">
            <div>
              <p class="font-serif text-2xl font-semibold text-white tabular-nums">5 Ceramides</p>
              <p class="text-xs text-[#B7A5A2] mt-1">Identical to human skin matrix</p>
            </div>
            <div>
              <p class="font-serif text-2xl font-semibold text-white">Zero White Cast</p>
              <p class="text-xs text-[#B7A5A2] mt-1">Formulated for diverse skin tones</p>
            </div>
          </div>
          <div class="pt-3">
            <router-link
              to="/about"
              class="inline-block px-7 py-3 rounded-lg bg-[#C77D87] text-white font-medium text-xs uppercase tracking-wider hover:bg-[#B26772] transition-colors"
            >
              Learn Our Clinical Story
            </router-link>
          </div>
        </div>

        <div class="lg:col-span-5 bg-white/5 p-8 flex items-center justify-center">
          <img
            src="/storage/banner/banner-section-1.png"
            alt="SafeCell Beauty Rituals"
            class="rounded-xl max-h-96 object-cover shadow-lg border border-white/10"
            @error="$event.target.src = '/storage/product/serum-prod-2.png'"
          />
        </div>
      </div>
    </section>

    <!-- 6. Shop by Skincare Routine -->
    <section class="bg-white border-y border-[#F0E4E2] py-14">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
          <p class="text-[11px] font-medium tracking-[0.14em] uppercase text-[#AD626D]">Step-by-Step Regimen</p>
          <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] mt-1">Shop by Skincare Routine</h2>
          <p class="text-[#726161] text-xs sm:text-sm mt-2">
            Build your morning and evening skincare ritual with targeted steps designed to work in synergy.
          </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
          <router-link
            v-for="(step, idx) in routineSteps"
            :key="step.to"
            :to="step.to"
            class="bg-[#FFF9F7] rounded-xl p-6 text-center hover:bg-white transition-colors border border-[#F0E4E2] hover:border-[#C77D87] group"
            :class="idx === 4 ? 'col-span-2 md:col-span-1' : ''"
          >
            <span class="text-[10px] font-medium tracking-[0.14em] uppercase text-[#9A8989] block mb-2">Step 0{{ idx + 1 }}</span>
            <span class="w-12 h-12 rounded-full bg-white border border-[#F0E4E2] flex items-center justify-center mx-auto text-[#C77D87] mb-3 group-hover:scale-110 transition-transform">
              <component :is="step.icon" class="w-5 h-5" />
            </span>
            <h3 class="font-serif font-semibold text-[#292323] text-base">{{ step.name }}</h3>
            <p class="text-[11px] text-[#726161] mt-1">{{ step.description }}</p>
          </router-link>
        </div>
      </div>
    </section>

    <!-- 7. Featured Launches & New Arrivals -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
          <p class="text-[11px] font-medium tracking-[0.14em] uppercase text-[#AD626D]">Fresh from the Lab</p>
          <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] mt-1">New Arrivals</h2>
        </div>
        <router-link to="/shop?sort=newest" class="text-sm font-medium text-[#AD626D] hover:underline inline-flex items-center">
          Explore All New Launches →
        </router-link>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <ProductCard
          v-for="product in productStore.newArrivals.slice(0, 4)"
          :key="product.id"
          :product="product"
          @quick-view="$emit('open-quick-view', $event)"
        />
      </div>
    </section>

    <!-- 8. Verified Customer Testimonials -->
    <section class="bg-white border-y border-[#F0E4E2] py-14">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
          <p class="text-[11px] font-medium tracking-[0.14em] uppercase text-[#AD626D]">Real Results</p>
          <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] mt-1">Loved by Our Community</h2>
          <p class="text-[#726161] text-xs sm:text-sm mt-2">
            Over 10,000 skincare enthusiasts have made SafeCell their everyday confidence ritual.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <blockquote
            v-for="item in testimonials"
            :key="item.name"
            class="rounded-xl bg-white border border-[#F0E4E2] p-6 sm:p-8 flex flex-col justify-between"
          >
            <div>
              <div class="flex items-center gap-1 text-[#C77D87] mb-3">
                <Star v-for="i in 5" :key="i" class="w-3.5 h-3.5 fill-current" />
              </div>
              <h4 class="font-serif text-lg font-semibold text-[#292323] mb-2 leading-snug">"{{ item.title }}"</h4>
              <p class="text-xs sm:text-sm text-[#5C4E4E] leading-relaxed">
                "{{ item.quote }}"
              </p>
            </div>
            <div class="mt-6 pt-4 border-t border-[#F6ECEA] flex items-center justify-between gap-2">
              <div>
                <p class="text-xs font-semibold text-[#292323]">{{ item.name }}</p>
                <p class="text-[11px] text-[#726161]">{{ item.meta }}</p>
              </div>
              <span class="text-[10px] uppercase font-medium bg-[#EAF6F1] text-[#26966F] px-2.5 py-0.5 rounded-full">Verified</span>
            </div>
          </blockquote>
        </div>
      </div>
    </section>

    <!-- 9. Instagram Inspiration Gallery -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
      <div class="text-center mb-8">
        <p class="text-[11px] font-medium tracking-[0.14em] uppercase text-[#AD626D]">#SafeCellRitual</p>
        <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-[#292323] mt-1">Follow Our Skincare Journey</h2>
        <p class="text-xs text-[#726161] mt-1">Tag @safecellofficial to be featured on our editorial gallery</p>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div
          v-for="shot in galleryShots"
          :key="shot.handle"
          class="aspect-square bg-[#F9F2F0] rounded-xl overflow-hidden relative group border border-[#F0E4E2]"
        >
          <img :src="shot.src" :alt="shot.alt" class="w-full h-full object-contain p-4 group-hover:scale-110 transition duration-500" />
          <div class="absolute inset-0 bg-[#292323]/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-xs font-medium">
            {{ shot.handle }}
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { FlaskConical, Leaf, ShieldCheck, Sparkles, Star, Sun, Droplets, Truck, Wind, SprayCan } from 'lucide-vue-next';
import ProductCard from '@/components/common/ProductCard.vue';
import { useProductStore } from '@/stores/productStore';
import { useCategoryStore } from '@/stores/categoryStore';

defineEmits(['open-quick-view']);

const productStore = useProductStore();
const categoryStore = useCategoryStore();

onMounted(() => {
  productStore.fetchHomeSections();
  categoryStore.fetchCategoriesAndBrands();
});

// Presentational only: step metadata for the routine section (routes preserved below)
const routineSteps = [
  { name: 'Cleanse', description: 'Wash without tightness', to: '/shop?routine_step=Cleanse', icon: Wind },
  { name: 'Tone', description: 'Clarify & balance pH', to: '/shop?routine_step=Tone', icon: Droplets },
  { name: 'Treat', description: 'High-potency serums', to: '/shop?routine_step=Treat', icon: Sparkles },
  { name: 'Moisturize', description: 'Lock in 72h hydration', to: '/shop?routine_step=Moisturize', icon: SprayCan },
  { name: 'Protect', description: 'Invisible SPF 50+ PA++++', to: '/shop?routine_step=Protect', icon: Sun },
];

// Presentational only: existing testimonial copy restructured for the Veloura card recipe
const testimonials = [
  {
    title: 'My damaged barrier healed in under a week.',
    quote: 'After over-exfoliating with harsh peelings, my cheeks were burning and raw. The SafeCell Barrier Serum calmed the redness overnight and completely restored my skin texture.',
    name: 'Dr. Meera Iyer',
    meta: 'Verified Buyer • Mumbai',
  },
  {
    title: 'Finally an SPF 50 that is actually invisible!',
    quote: "As someone with duskier skin, sunscreens have always left an awful ghostly white cast. SafeCell Invisible Fluid melts like water and doesn't make my T-zone oily at all.",
    name: 'Rohan Kapoor',
    meta: 'Verified Buyer • Bengaluru',
  },
  {
    title: 'The Glass Skin Kit is worth every rupee.',
    quote: 'I bought the 4-step kit for a wedding and ended up subscribing. The vitamin C serum combined with the cloud cream gave me that coveted natural bridal glow without heavy makeup.',
    name: 'Ananya Sen',
    meta: 'Verified Buyer • New Delhi',
  },
];

// Presentational only: gallery image metadata
const galleryShots = [
  { src: '/storage/product/serum-prod-1.png', alt: 'SafeCell Ritual', handle: '@ananya.glows' },
  { src: '/storage/product/serum-prod-6.png', alt: 'SafeCell SPF', handle: '@rohan_skincare' },
  { src: '/storage/product/serum-prod-4.png', alt: 'SafeCell Dewy Cream', handle: '@derm_meera' },
  { src: '/storage/product/serum-prod-12.png', alt: 'SafeCell Lip Butter', handle: '@priya_beauty' },
];
</script>
