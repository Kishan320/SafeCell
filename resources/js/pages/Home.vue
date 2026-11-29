<template>
  <div>
    <!-- 1. Hero Campaign Banner -->
    <section class="relative bg-muted overflow-hidden">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-32 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Hero Text -->
        <div class="lg:col-span-7 space-y-6 z-10">
          <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-card border border-border shadow-xs">
            <span class="w-2 h-2 rounded-full bg-primary"></span>
            <span class="text-xs uppercase tracking-wider font-semibold text-muted-foreground">Dermatological Innovation</span>
          </div>

          <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-foreground leading-[1.15]">
            Your Skin. <br />
            <span class="font-normal text-muted-foreground">Your Confidence.</span> <br />
            Your Everyday Ritual.
          </h1>

          <p class="text-base sm:text-lg text-muted-foreground max-w-xl leading-relaxed">
            Biomimetic formulas engineered with multi-peptides, pure ceramides, and clinical antioxidants to restore your skin barrier at the cellular foundation.
          </p>

          <div class="pt-4 flex flex-col sm:flex-row gap-4 sm:items-center">
            <router-link
              to="/shop"
              class="px-8 py-4 rounded-lg bg-primary text-primary-foreground font-semibold text-sm hover:bg-primary/90 transition-all shadow-lg text-center hover:scale-105"
            >
              Explore Formulations →
            </router-link>
            <router-link
              to="/shop?category=skincare-essentials"
              class="px-8 py-4 rounded-lg bg-card border border-border text-foreground font-semibold text-sm hover:bg-muted transition-all text-center"
            >
              Discover The Routine Kit
            </router-link>
          </div>

          <!-- Mini trust counters -->
          <div class="pt-8 border-t border-border flex items-center space-x-8 text-xs text-muted-foreground">
            <div>
              <p class="text-2xl font-bold text-foreground">98%</p>
              <p>Barrier recovery in 7 days</p>
            </div>
            <div class="w-px h-8 bg-border"></div>
            <div>
              <p class="text-2xl font-bold text-foreground">100%</p>
              <p>Clean & dermatologically tested</p>
            </div>
            <div class="w-px h-8 bg-border"></div>
            <div>
              <p class="text-2xl font-bold text-foreground">4.9★</p>
              <p>Over 10,000+ happy rituals</p>
            </div>
          </div>
        </div>

        <!-- Hero Image -->
        <div class="lg:col-span-5 relative flex justify-center">
          <div class="relative w-full max-w-md aspect-[4/5] rounded-xl overflow-hidden shadow-xl border-4 border-card bg-card flex items-center justify-center">
            <img
              src="/storage/product/serum-prod-1.png"
              alt="Cellular Barrier Recovery Serum"
              class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
            />
            <!-- Floating badge -->
            <div class="absolute bottom-6 left-6 right-6 bg-card/95 backdrop-blur-md p-4 rounded-xl shadow-xl border border-border flex items-center justify-between">
              <div>
                <p class="text-[10px] uppercase tracking-wider font-bold text-primary">Star Innovation</p>
                <p class="text-sm font-bold text-foreground">Cellular Barrier Recovery Serum</p>
                <p class="text-xs text-muted-foreground">₹1,104.15 • 5 Ceramides</p>
              </div>
              <router-link
                to="/product/safecell-cellular-barrier-recovery-serum"
                class="w-9 h-9 rounded-lg bg-primary text-primary-foreground flex items-center justify-center text-sm font-bold hover:bg-primary/90 transition"
              >
                →
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. Trust Pillars Strip -->
    <section class="bg-card border-y border-border py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
        <div class="flex items-center justify-center space-x-3">
          <span class="w-10 h-10 rounded-full bg-muted border border-border flex items-center justify-center text-foreground text-lg">🧪</span>
          <div class="text-left">
            <p class="text-xs font-bold text-foreground">Clinical Actives</p>
            <p class="text-[11px] text-muted-foreground">Proven peptides & vitamins</p>
          </div>
        </div>
        <div class="flex items-center justify-center space-x-3">
          <span class="w-10 h-10 rounded-full bg-muted border border-border flex items-center justify-center text-foreground text-lg">🌿</span>
          <div class="text-left">
            <p class="text-xs font-bold text-foreground">Biomimetic Pure</p>
            <p class="text-[11px] text-muted-foreground">Non-comedogenic & gentle</p>
          </div>
        </div>
        <div class="flex items-center justify-center space-x-3">
          <span class="w-10 h-10 rounded-full bg-muted border border-border flex items-center justify-center text-foreground text-lg">📦</span>
          <div class="text-left">
            <p class="text-xs font-bold text-foreground">Free Express Delivery</p>
            <p class="text-[11px] text-muted-foreground">On all orders above ₹499</p>
          </div>
        </div>
        <div class="flex items-center justify-center space-x-3">
          <span class="w-10 h-10 rounded-full bg-muted border border-border flex items-center justify-center text-foreground text-lg">🛡</span>
          <div class="text-left">
            <p class="text-xs font-bold text-foreground">Cash on Delivery</p>
            <p class="text-[11px] text-muted-foreground">Pay safely at your door</p>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. Shop by Category -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10">
        <div>
          <span class="text-xs uppercase tracking-wider font-semibold text-muted-foreground">Curated Formulas</span>
          <h2 class="text-2xl sm:text-3xl font-bold text-foreground mt-1">Shop by Category</h2>
        </div>
        <router-link to="/shop" class="mt-4 sm:mt-0 text-xs font-bold text-foreground hover:text-primary underline tracking-wider uppercase">
          View All Formulas →
        </router-link>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-6">
        <router-link
          v-for="cat in categoryStore.categories.slice(0, 6)"
          :key="cat.id"
          :to="`/shop?category=${cat.slug}`"
          class="group bg-card rounded-xl p-4 text-center border border-border card-hover flex flex-col items-center"
        >
          <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-muted flex items-center justify-center p-3 mb-3 group-hover:scale-105 transition-transform duration-300">
            <img
              :src="cat.image || '/storage/def.png'"
              :alt="cat.name"
              class="max-h-full max-w-full object-contain"
            />
          </div>
          <h3 class="text-sm sm:text-base font-semibold text-foreground group-hover:text-primary transition-colors">
            {{ cat.name }}
          </h3>
          <p class="text-[11px] text-muted-foreground mt-0.5">
            {{ cat.products_count || 0 }} formulas
          </p>
        </router-link>
      </div>
    </section>

    <!-- 4. Best Sellers Section -->
    <section class="bg-muted/40 py-16 border-y border-border">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10">
          <div>
            <span class="text-xs uppercase tracking-wider font-semibold text-muted-foreground">Customer Favorites</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-foreground mt-1">Best Selling Rituals</h2>
          </div>
          <router-link to="/shop?sort=popular" class="mt-4 sm:mt-0 text-xs font-bold text-foreground hover:text-primary underline tracking-wider uppercase">
            Browse All Best Sellers →
          </router-link>
        </div>

        <div v-if="productStore.bestSellers.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <ProductCard
            v-for="product in productStore.bestSellers.slice(0, 4)"
            :key="product.id"
            :product="product"
            @quick-view="$emit('open-quick-view', $event)"
          />
        </div>

        <div v-else class="text-center py-12 text-muted-foreground text-sm">
          Loading best seller formulations...
        </div>
      </div>
    </section>

    <!-- 5. Editorial Brand Story -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
      <div class="bg-primary rounded-xl text-primary-foreground overflow-hidden grid grid-cols-1 lg:grid-cols-12 shadow-2xl">
        <div class="lg:col-span-7 p-8 sm:p-12 lg:p-16 flex flex-col justify-center space-y-6">
          <span class="text-xs uppercase tracking-wider text-primary-foreground/70 font-semibold">The SafeCell Philosophy</span>
          <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight">
            Skincare rooted in <br />cellular barrier defense.
          </h2>
          <p class="text-primary-foreground/80 text-sm sm:text-base leading-relaxed">
            Most modern skincare overwhelms the skin with harsh acids and synthetic fragrances. SafeCell was created on a single uncompromising standard: formulate biomimetic active lipids that mirror your skin’s biological lipid bilayer.
          </p>
          <div class="grid grid-cols-2 gap-6 pt-4">
            <div>
              <p class="text-xl font-bold text-primary-foreground">5 Ceramides</p>
              <p class="text-xs text-primary-foreground/60 mt-1">Identical to human skin matrix</p>
            </div>
            <div>
              <p class="text-xl font-bold text-primary-foreground/90">Zero White Cast</p>
              <p class="text-xs text-primary-foreground/60 mt-1">Formulated for diverse skin tones</p>
            </div>
          </div>
          <div class="pt-4">
            <router-link
              to="/about"
              class="inline-block px-8 py-3.5 rounded-lg bg-secondary text-secondary-foreground font-semibold text-xs uppercase tracking-wider hover:bg-secondary/90 transition"
            >
              Learn Our Clinical Story
            </router-link>
          </div>
        </div>

        <div class="lg:col-span-5 bg-primary/10 p-8 flex items-center justify-center">
          <img
            src="/storage/banner/banner-section-1.png"
            alt="SafeCell Beauty Rituals"
            class="rounded-xl max-h-96 object-cover shadow-lg"
            @error="$event.target.src = '/storage/product/serum-prod-2.png'"
          />
        </div>
      </div>
    </section>

    <!-- 6. Shop by Skincare Routine -->
    <section class="bg-card py-16 border-t border-border">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
          <span class="text-xs uppercase tracking-wider font-semibold text-muted-foreground">Step-by-Step Regimen</span>
          <h2 class="text-2xl sm:text-3xl font-bold text-foreground mt-1">Shop by Skincare Routine</h2>
          <p class="text-muted-foreground text-xs sm:text-sm mt-2">
            Build your morning and evening skincare ritual with targeted steps designed to work in synergy.
          </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
          <router-link
            to="/shop?routine_step=Cleanse"
            class="bg-muted rounded-xl p-6 text-center hover:bg-card transition-colors border border-border group"
          >
            <span class="text-xs font-bold text-muted-foreground block mb-1">STEP 01</span>
            <span class="w-12 h-12 rounded-full bg-card flex items-center justify-center mx-auto text-xl shadow-xs mb-3 group-hover:scale-110 transition-transform">🫧</span>
            <h3 class="font-bold text-foreground text-base">Cleanse</h3>
            <p class="text-[11px] text-muted-foreground mt-1">Wash without tightness</p>
          </router-link>

          <router-link
            to="/shop?routine_step=Tone"
            class="bg-muted rounded-xl p-6 text-center hover:bg-card transition-colors border border-border group"
          >
            <span class="text-xs font-bold text-muted-foreground block mb-1">STEP 02</span>
            <span class="w-12 h-12 rounded-full bg-card flex items-center justify-center mx-auto text-xl shadow-xs mb-3 group-hover:scale-110 transition-transform">💧</span>
            <h3 class="font-bold text-foreground text-base">Tone</h3>
            <p class="text-[11px] text-muted-foreground mt-1">Clarify & balance pH</p>
          </router-link>

          <router-link
            to="/shop?routine_step=Treat"
            class="bg-muted rounded-xl p-6 text-center hover:bg-card transition-colors border border-border group"
          >
            <span class="text-xs font-bold text-muted-foreground block mb-1">STEP 03</span>
            <span class="w-12 h-12 rounded-full bg-card flex items-center justify-center mx-auto text-xl shadow-xs mb-3 group-hover:scale-110 transition-transform">✨</span>
            <h3 class="font-bold text-foreground text-base">Treat</h3>
            <p class="text-[11px] text-muted-foreground mt-1">High-potency serums</p>
          </router-link>

          <router-link
            to="/shop?routine_step=Moisturize"
            class="bg-muted rounded-xl p-6 text-center hover:bg-card transition-colors border border-border group"
          >
            <span class="text-xs font-bold text-muted-foreground block mb-1">STEP 04</span>
            <span class="w-12 h-12 rounded-full bg-card flex items-center justify-center mx-auto text-xl shadow-xs mb-3 group-hover:scale-110 transition-transform">🧴</span>
            <h3 class="font-bold text-foreground text-base">Moisturize</h3>
            <p class="text-[11px] text-muted-foreground mt-1">Lock in 72h hydration</p>
          </router-link>

          <router-link
            to="/shop?routine_step=Protect"
            class="bg-muted rounded-xl p-6 text-center hover:bg-card transition-colors border border-border group col-span-2 md:col-span-1"
          >
            <span class="text-xs font-bold text-muted-foreground block mb-1">STEP 05</span>
            <span class="w-12 h-12 rounded-full bg-card flex items-center justify-center mx-auto text-xl shadow-xs mb-3 group-hover:scale-110 transition-transform">☀️</span>
            <h3 class="font-bold text-foreground text-base">Protect</h3>
            <p class="text-[11px] text-muted-foreground mt-1">Invisible SPF 50+ PA++++</p>
          </router-link>
        </div>
      </div>
    </section>

    <!-- 7. Featured Launches & New Arrivals -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10">
        <div>
          <span class="text-xs uppercase tracking-wider font-semibold text-muted-foreground">Fresh from the Lab</span>
          <h2 class="text-2xl sm:text-3xl font-bold text-foreground mt-1">New Arrivals</h2>
        </div>
        <router-link to="/shop?sort=newest" class="mt-4 sm:mt-0 text-xs font-bold text-foreground hover:text-primary underline tracking-wider uppercase">
          Explore All New Launches →
        </router-link>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <ProductCard
          v-for="product in productStore.newArrivals.slice(0, 4)"
          :key="product.id"
          :product="product"
          @quick-view="$emit('open-quick-view', $event)"
        />
      </div>
    </section>

    <!-- 8. Verified Customer Testimonials -->
    <section class="bg-muted py-16 border-t border-border">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
          <span class="text-xs uppercase tracking-wider font-semibold text-muted-foreground">Real Results</span>
          <h2 class="text-2xl sm:text-3xl font-bold text-foreground mt-1">Loved by Our Community</h2>
          <p class="text-muted-foreground text-xs sm:text-sm mt-2">
            Over 10,000 skincare enthusiasts have made SafeCell their everyday confidence ritual.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div class="bg-card rounded-xl p-6 sm:p-8 shadow-sm border border-border flex flex-col justify-between">
            <div>
              <div class="flex text-warning mb-3">★★★★★</div>
              <h4 class="font-bold text-base text-foreground mb-2">"My damaged barrier healed in under a week."</h4>
              <p class="text-xs sm:text-sm text-muted-foreground leading-relaxed">
                "After over-exfoliating with harsh peelings, my cheeks were burning and raw. The SafeCell Barrier Serum calmed the redness overnight and completely restored my skin texture."
              </p>
            </div>
            <div class="mt-6 pt-4 border-t border-border flex items-center justify-between">
              <div>
                <p class="text-xs font-bold text-foreground">Dr. Meera Iyer</p>
                <p class="text-[11px] text-muted-foreground">Verified Buyer • Mumbai</p>
              </div>
              <span class="text-[10px] uppercase font-semibold text-positive bg-positive-bg px-2.5 py-0.5 rounded-full">Verified</span>
            </div>
          </div>

          <div class="bg-card rounded-xl p-6 sm:p-8 shadow-sm border border-border flex flex-col justify-between">
            <div>
              <div class="flex text-warning mb-3">★★★★★</div>
              <h4 class="font-bold text-base text-foreground mb-2">"Finally an SPF 50 that is actually invisible!"</h4>
              <p class="text-xs sm:text-sm text-muted-foreground leading-relaxed">
                "As someone with duskier skin, sunscreens have always left an awful ghostly white cast. SafeCell Invisible Fluid melts like water and doesn't make my T-zone oily at all."
              </p>
            </div>
            <div class="mt-6 pt-4 border-t border-border flex items-center justify-between">
              <div>
                <p class="text-xs font-bold text-foreground">Rohan Kapoor</p>
                <p class="text-[11px] text-muted-foreground">Verified Buyer • Bengaluru</p>
              </div>
              <span class="text-[10px] uppercase font-semibold text-positive bg-positive-bg px-2.5 py-0.5 rounded-full">Verified</span>
            </div>
          </div>

          <div class="bg-card rounded-xl p-6 sm:p-8 shadow-sm border border-border flex flex-col justify-between">
            <div>
              <div class="flex text-warning mb-3">★★★★★</div>
              <h4 class="font-bold text-base text-foreground mb-2">"The Glass Skin Kit is worth every rupee."</h4>
              <p class="text-xs sm:text-sm text-muted-foreground leading-relaxed">
                "I bought the 4-step kit for a wedding and ended up subscribing. The vitamin C serum combined with the cloud cream gave me that coveted natural bridal glow without heavy makeup."
              </p>
            </div>
            <div class="mt-6 pt-4 border-t border-border flex items-center justify-between">
              <div>
                <p class="text-xs font-bold text-foreground">Ananya Sen</p>
                <p class="text-[11px] text-muted-foreground">Verified Buyer • New Delhi</p>
              </div>
              <span class="text-[10px] uppercase font-semibold text-positive bg-positive-bg px-2.5 py-0.5 rounded-full">Verified</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 9. Instagram Inspiration Gallery -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <div class="text-center mb-8">
        <span class="text-xs uppercase tracking-wider font-semibold text-muted-foreground">#SafeCellRitual</span>
        <h2 class="text-xl sm:text-2xl font-bold text-foreground mt-1">Follow Our Skincare Journey</h2>
        <p class="text-xs text-muted-foreground mt-1">Tag @safecellofficial to be featured on our editorial gallery</p>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="aspect-square bg-muted rounded-xl overflow-hidden relative group">
          <img src="/storage/product/serum-prod-1.png" alt="SafeCell Ritual" class="w-full h-full object-contain p-4 group-hover:scale-110 transition duration-500" />
          <div class="absolute inset-0 bg-primary/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-primary-foreground text-xs font-semibold">
            @ananya.glows
          </div>
        </div>
        <div class="aspect-square bg-muted rounded-xl overflow-hidden relative group">
          <img src="/storage/product/serum-prod-6.png" alt="SafeCell SPF" class="w-full h-full object-contain p-4 group-hover:scale-110 transition duration-500" />
          <div class="absolute inset-0 bg-primary/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-primary-foreground text-xs font-semibold">
            @rohan_skincare
          </div>
        </div>
        <div class="aspect-square bg-muted rounded-xl overflow-hidden relative group">
          <img src="/storage/product/serum-prod-4.png" alt="SafeCell Dewy Cream" class="w-full h-full object-contain p-4 group-hover:scale-110 transition duration-500" />
          <div class="absolute inset-0 bg-primary/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-primary-foreground text-xs font-semibold">
            @derm_meera
          </div>
        </div>
        <div class="aspect-square bg-muted rounded-xl overflow-hidden relative group">
          <img src="/storage/product/serum-prod-12.png" alt="SafeCell Lip Butter" class="w-full h-full object-contain p-4 group-hover:scale-110 transition duration-500" />
          <div class="absolute inset-0 bg-primary/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-primary-foreground text-xs font-semibold">
            @priya_beauty
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { onMounted } from 'vue';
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
</script>
