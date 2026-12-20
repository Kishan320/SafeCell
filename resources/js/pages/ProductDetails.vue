<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    <!-- Breadcrumbs -->
    <nav class="flex items-center flex-wrap gap-2 text-xs text-[#726161] mb-6" aria-label="Breadcrumb">
      <router-link to="/" class="hover:text-[#26201E]">Home</router-link>
      <span>/</span>
      <router-link to="/shop" class="hover:text-[#26201E]">Body Lotion Packs</router-link>
      <span>/</span>
      <span class="text-[#292323] font-medium truncate max-w-xs">{{ product?.name }}</span>
    </nav>

    <!-- Loading State -->
    <div v-if="productStore.detailLoading" class="text-center py-32">
      <div class="w-12 h-12 border-2 border-[#E9DDD2] border-t-[#26201E] rounded-full animate-spin mx-auto mb-4"></div>
      <p class="text-sm font-medium text-[#726161]">Loading product details...</p>
    </div>

    <!-- Main Product Section -->
    <div v-else-if="product" class="space-y-14">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
        <!-- Left: Full 14-Image Gallery (sticky, 6 cols) -->
        <div class="lg:col-span-6 space-y-3 lg:sticky lg:top-24">
          <!-- Main Display Image -->
          <div class="aspect-square bg-white rounded-3xl border border-[#E9DDD2] overflow-hidden relative shadow-sm">
            <img
              :src="activeImage || product.thumbnail || '/storage/def.png'"
              :alt="product.name"
              class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
            />
            <span
              v-if="product.discount_percentage > 0"
              class="absolute top-4 left-4 bg-[#26201E] text-white text-[11px] font-bold px-3 py-1 rounded-full shadow"
            >
              {{ product.discount_percentage }}% OFF
            </span>
          </div>

          <!-- Scrollable Thumbnails Grid (all 14 images) -->
          <div v-if="product.images && product.images.length > 1" class="grid grid-cols-5 sm:grid-cols-7 gap-2">
            <button
              v-for="(img, idx) in product.images"
              :key="img.id"
              type="button"
              @click="activeImage = img.image"
              :aria-label="`View image ${idx + 1}`"
              class="aspect-square rounded-xl bg-white overflow-hidden border-2 transition-all cursor-pointer"
              :class="activeImage === img.image ? 'border-[#26201E] shadow-sm' : 'border-[#E9DDD2] opacity-70 hover:opacity-100'"
            >
              <img :src="img.image" :alt="`${product.name} view ${idx + 1}`" class="w-full h-full object-cover" loading="lazy" />
            </button>
          </div>
        </div>

        <!-- Right: Information & Buy Actions (6 cols) -->
        <div class="lg:col-span-6 bg-white rounded-3xl border border-[#E9DDD2] p-6 sm:p-8 space-y-6 shadow-xs">
          <div>
            <div class="flex items-center justify-between gap-2 text-[11px] text-[#726161]">
              <span class="font-bold uppercase tracking-[0.16em] text-[#26201E]">
                {{ product.brand?.name || 'SafeCell' }} • Rejuvenation • Protection • Purity
              </span>
              <span class="font-mono text-[11px] shrink-0">
                {{ product.sku }}
              </span>
            </div>

            <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] mt-2 leading-tight">
              {{ product.name }}
            </h1>

            <!-- Ratings -->
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 mt-3 text-xs text-[#726161]">
              <span class="inline-flex items-center gap-1.5 text-[#292323] font-semibold tabular-nums">
                <RatingStars :rating="product.rating || 4.9" :count="product.reviews_count || 0" />
              </span>
              <span>·</span>
              <a href="#reviews-section" class="hover:text-[#26201E] underline cursor-pointer">
                Read reviews
              </a>
              <span>·</span>
              <span class="inline-flex items-center gap-1 text-[#26966F] font-semibold">
                <BadgeCheck class="w-3.5 h-3.5" />
                Dermatologist Tested
              </span>
            </div>
          </div>

          <!-- Pricing Box -->
          <div class="py-4 border-y border-[#F0E4E2] flex flex-wrap items-baseline gap-x-3 gap-y-1">
            <span class="text-3xl font-bold text-[#26201E] tabular-nums">
              {{ product.formatted_final_price || ('₹' + Number(product.price).toFixed(2)) }}
            </span>
            <span v-if="product.discount > 0" class="text-base text-[#9A8989] line-through tabular-nums">
              {{ product.formatted_price }}
            </span>
            <span v-if="product.discount_percentage > 0" class="px-2.5 py-0.5 rounded-full bg-[#EAF6F1] text-[#26966F] text-xs font-semibold">
              Save ₹{{ (Number(product.price) - Number(product.final_price)).toLocaleString('en-IN') }} ({{ product.discount_percentage }}% OFF)
            </span>
            <span class="text-xs text-[#726161] ml-auto font-medium">Incl. all taxes</span>
          </div>

          <!-- Short Description -->
          <p class="text-sm text-[#4A3B3F] leading-relaxed">
            {{ product.short_description || product.description }}
          </p>

          <!-- Switch Pack Option (1, 2, 3 Packs) -->
          <div class="space-y-2.5">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-[#292323]">
              Choose Pack Size:
            </p>
            <div class="grid grid-cols-3 gap-2.5">
              <router-link
                v-for="packOpt in packOptions"
                :key="packOpt.slug"
                :to="`/product/${packOpt.slug}`"
                class="rounded-xl p-3 border-2 text-center transition-all"
                :class="product.slug === packOpt.slug
                  ? 'border-[#26201E] bg-[#FBF2F4] text-[#26201E] shadow-xs'
                  : 'border-[#E9DDD2] bg-white text-[#292323] hover:border-[#26201E]/60'"
              >
                <span class="block text-xs font-bold">{{ packOpt.title }}</span>
                <span class="block text-[11px] text-[#726161]">{{ packOpt.ml }}</span>
                <span class="block text-sm font-bold mt-1 tabular-nums">₹{{ packOpt.price }}</span>
                <span class="block text-[10px] font-semibold text-[#26966F]">{{ packOpt.badge }}</span>
              </router-link>
            </div>
          </div>

          <!-- Attributes -->
          <div class="grid grid-cols-2 gap-3 text-xs">
            <div class="bg-[#FFF9F7] p-3 rounded-xl border border-[#F0E4E2]">
              <span class="text-[#726161] font-medium block">Skin Type:</span>
              <span class="font-semibold text-[#292323]">{{ product.skin_type || 'All Skin Types' }}</span>
            </div>
            <div class="bg-[#FFF9F7] p-3 rounded-xl border border-[#F0E4E2]">
              <span class="text-[#726161] font-medium block">Net Volume:</span>
              <span class="font-semibold text-[#292323]">{{ product.unit }}</span>
            </div>
          </div>

          <!-- Quantity & Purchase Actions -->
          <div class="space-y-3 pt-1">
            <div class="flex flex-wrap items-center gap-3">
              <div class="inline-flex items-center rounded-xl border border-[#E9DDD2] bg-white">
                <button
                  type="button"
                  @click="qty = Math.max(1, qty - 1)"
                  aria-label="Decrease quantity"
                  class="w-10 h-11 flex items-center justify-center text-[#726161] hover:bg-[#FBF2F4] hover:text-[#26201E] cursor-pointer transition-colors"
                >
                  <Minus class="w-4 h-4" />
                </button>
                <span class="w-10 text-center text-sm font-semibold text-[#292323] tabular-nums">{{ qty }}</span>
                <button
                  type="button"
                  @click="qty++"
                  aria-label="Increase quantity"
                  class="w-10 h-11 flex items-center justify-center text-[#726161] hover:bg-[#FBF2F4] hover:text-[#26201E] cursor-pointer transition-colors"
                >
                  <Plus class="w-4 h-4" />
                </button>
              </div>

              <button
                type="button"
                @click="handleAddToCart"
                :disabled="adding || product.stock <= 0"
                class="flex-1 py-3 px-6 rounded-xl bg-[#292323] text-white font-semibold text-sm hover:bg-[#3F3636] transition-colors disabled:bg-[#F5E8E6] disabled:text-[#9A8989] disabled:cursor-not-allowed inline-flex items-center justify-center gap-2 cursor-pointer"
              >
                <ShoppingBag class="w-4 h-4" />
                <span>{{ adding ? 'Adding...' : (product.stock <= 0 ? 'Out of Stock' : 'Add to Bag') }}</span>
              </button>

              <button
                type="button"
                @click="wishlistStore.toggleWishlist(product)"
                class="p-3 rounded-xl border border-[#E9DDD2] bg-white hover:border-[#26201E] transition-colors cursor-pointer"
                :title="isInWishlist ? 'Remove from Wishlist' : 'Add to Wishlist'"
                :aria-label="isInWishlist ? 'Remove from Wishlist' : 'Add to Wishlist'"
              >
                <Heart
                  class="w-5 h-5"
                  :class="isInWishlist ? 'fill-[#26201E] text-[#26201E]' : 'text-[#726161] hover:text-[#26201E]'"
                />
              </button>
            </div>

            <button
              type="button"
              @click="handleBuyNow"
              :disabled="product.stock <= 0"
              class="w-full py-3.5 px-6 rounded-xl bg-[#26201E] text-white font-semibold text-sm hover:bg-[#9E7B3B] transition-colors disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer shadow-lg shadow-[#26201E]/20"
            >
              Buy It Now • Free Express Delivery
            </button>
          </div>

          <!-- Guarantee Badges -->
          <div class="pt-4 border-t border-[#F0E4E2] grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-[#4A3B3F]">
            <div class="flex items-center gap-2">
              <Truck class="w-4 h-4 text-[#26201E] shrink-0" />
              <span>Free Express Delivery Included</span>
            </div>
            <div class="flex items-center gap-2">
              <Banknote class="w-4 h-4 text-[#26201E] shrink-0" />
              <span>Cash on Delivery Available</span>
            </div>
            <div class="flex items-center gap-2">
              <Sparkles class="w-4 h-4 text-[#26201E] shrink-0" />
              <span>Paraben Free &amp; Cruelty Free</span>
            </div>
            <div class="flex items-center gap-2">
              <FlaskConical class="w-4 h-4 text-[#26201E] shrink-0" />
              <span>In Vivo &amp; Dermatologist Tested</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Tabbed Formula Information Section -->
      <div class="bg-white rounded-3xl border border-[#E9DDD2] overflow-hidden">
        <div class="flex items-center gap-1 overflow-x-auto border-b border-[#F0E4E2] px-4 pt-3 bg-[#FBF2F4]">
          <button
            v-for="tab in tabs"
            :key="tab.id"
            type="button"
            @click="activeTab = tab.id"
            class="px-4 py-2.5 text-sm font-semibold whitespace-nowrap border-b-2 transition-colors cursor-pointer"
            :class="activeTab === tab.id ? 'border-[#26201E] text-[#26201E]' : 'border-transparent text-[#726161] hover:text-[#292323]'"
          >
            {{ tab.label }}
          </button>
        </div>

        <div class="p-6 sm:p-8 text-sm text-[#4A3B3F] leading-relaxed">
          <div v-if="activeTab === 'benefits'" class="whitespace-pre-line space-y-3">
            <h2 class="font-serif text-2xl font-semibold text-[#292323]">6-in-1 Total Care Benefits</h2>
            <p>{{ product.key_benefits }}</p>
          </div>

          <div v-else-if="activeTab === 'ingredients'" class="space-y-3">
            <h2 class="font-serif text-2xl font-semibold text-[#292323]">5 Advanced Actives &amp; Full Formula</h2>
            <p class="font-mono text-xs bg-[#FBF2F4] p-4 rounded-xl border border-[#E9DDD2] leading-relaxed">
              {{ product.ingredients }}
            </p>
            <p class="text-xs text-[#726161]">
              Paraben Free • Cruelty Free • In Vivo Tested • Dermatologist Tested • Suitable for All Skin Types.
            </p>
          </div>

          <div v-else-if="activeTab === 'how_to_use'" class="whitespace-pre-line space-y-3">
            <h2 class="font-serif text-2xl font-semibold text-[#292323]">3-Step Daily Application Ritual</h2>
            <p>{{ product.how_to_use }}</p>
          </div>

          <div v-else-if="activeTab === 'description'" class="whitespace-pre-line space-y-3">
            <h2 class="font-serif text-2xl font-semibold text-[#292323]">About This Formula</h2>
            <p>{{ product.description }}</p>
          </div>
        </div>
      </div>

      <!-- Customer Reviews Section -->
      <section id="reviews-section" class="bg-white rounded-3xl border border-[#E9DDD2] p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-[#F0E4E2] gap-4">
          <div>
            <h2 class="font-serif text-2xl font-semibold text-[#292323]">Verified Customer Reviews</h2>
            <div class="flex items-center gap-2 mt-1.5">
              <RatingStars :rating="product.rating || 4.9" :show-count="false" />
              <span class="text-sm font-semibold text-[#292323] tabular-nums">{{ Number(product.rating || 4.9).toFixed(1) }} out of 5</span>
              <span class="text-xs text-[#726161] tabular-nums">({{ product.reviews_count || 0 }} ratings)</span>
            </div>
          </div>

          <button
            type="button"
            @click="showReviewForm = !showReviewForm"
            class="px-6 py-2.5 rounded-xl border border-[#26201E] text-[#26201E] text-xs font-semibold hover:bg-[#26201E] hover:text-white transition-colors cursor-pointer"
          >
            {{ showReviewForm ? 'Cancel Review' : 'Write a Review' }}
          </button>
        </div>

        <div v-if="showReviewForm" class="mt-6 p-6 rounded-2xl bg-[#FBF2F4] border border-[#E9DDD2]">
          <h3 class="font-serif text-lg font-semibold text-[#292323] mb-4">Leave Your Review</h3>

          <div v-if="!authStore.isAuthenticated" class="text-xs text-[#726161]">
            Please <router-link to="/login" class="underline font-semibold text-[#26201E]">sign in</router-link> to submit a verified product review.
          </div>

          <form v-else @submit.prevent="submitReview" class="space-y-4">
            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Your Rating:</label>
              <select v-model="newReview.rating" class="text-xs font-medium p-2.5 bg-white rounded-lg border border-[#E9DDD2] text-[#292323] focus:outline-none focus:border-[#26201E] cursor-pointer">
                <option value="5">5 Stars - Outstanding</option>
                <option value="4">4 Stars - Very Good</option>
                <option value="3">3 Stars - Average</option>
                <option value="2">2 Stars - Below Expectation</option>
                <option value="1">1 Star - Poor</option>
              </select>
            </div>

            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Review Title:</label>
              <input
                v-model="newReview.title"
                type="text"
                placeholder="e.g. Absorbs quickly and feels silky!"
                class="w-full text-xs px-3.5 py-2.5 bg-white rounded-lg border border-[#E9DDD2] outline-none text-[#292323] placeholder-[#9A8989] focus:border-[#26201E]"
              />
            </div>

            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Your Experience:</label>
              <textarea
                v-model="newReview.comment"
                required
                rows="4"
                placeholder="Share your thoughts on texture, hydration, and value..."
                class="w-full text-xs px-3.5 py-2.5 bg-white rounded-lg border border-[#E9DDD2] outline-none text-[#292323] placeholder-[#9A8989] focus:border-[#26201E] resize-y"
              ></textarea>
            </div>

            <button
              type="submit"
              :disabled="submittingReview"
              class="px-6 py-2.5 rounded-xl bg-[#26201E] text-white font-semibold text-xs hover:bg-[#9E7B3B] transition-colors disabled:opacity-50 cursor-pointer"
            >
              {{ submittingReview ? 'Submitting...' : 'Submit Review' }}
            </button>
          </form>
        </div>

        <div class="mt-8 space-y-4">
          <article
            v-for="rev in product.reviews"
            :key="rev.id"
            class="rounded-2xl bg-[#FFF9F7] border border-[#F0E4E2] p-5 space-y-2.5"
          >
            <div class="flex flex-wrap items-center justify-between gap-2">
              <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-full bg-[#FBF7EE] text-[#26201E] flex items-center justify-center font-semibold text-xs">
                  {{ rev.user?.name?.charAt(0) || 'U' }}
                </span>
                <span class="text-xs font-semibold text-[#292323]">{{ rev.user?.name || 'Verified Customer' }}</span>
                <span class="inline-flex items-center gap-1 text-[10px] font-semibold bg-[#EAF6F1] text-[#26966F] px-2.5 py-0.5 rounded-full">
                  <CheckCircle2 class="w-3 h-3" />
                  Verified Buyer
                </span>
              </div>
              <span class="text-xs text-[#726161] tabular-nums">{{ new Date(rev.created_at).toLocaleDateString() }}</span>
            </div>

            <RatingStars :rating="rev.rating" :show-count="false" />
            <h3 v-if="rev.title" class="font-serif text-lg font-semibold text-[#292323]">{{ rev.title }}</h3>
            <p class="text-sm text-[#4A3B3F] leading-relaxed">{{ rev.comment }}</p>
          </article>

          <div v-if="!product.reviews || product.reviews.length === 0" class="text-center py-6 text-xs text-[#726161]">
            No written reviews yet. Be the first to review this pack!
          </div>
        </div>
      </section>

      <!-- Other Pack Options -->
      <section v-if="productStore.relatedProducts.length > 0">
        <div class="mb-6">
          <p class="text-[11px] font-bold tracking-[0.16em] uppercase text-[#26201E]">Save More with Multi-Packs</p>
          <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-[#292323] mt-1">Other Pack Sizes</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <ProductCard
            v-for="rel in productStore.relatedProducts"
            :key="rel.id"
            :product="rel"
            @quick-view="router.push(`/product/${rel.slug}`)"
          />
        </div>
      </section>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { BadgeCheck, Banknote, CheckCircle2, FlaskConical, Heart, Minus, Plus, ShoppingBag, Sparkles, Truck } from 'lucide-vue-next';
import RatingStars from '@/components/common/RatingStars.vue';
import ProductCard from '@/components/common/ProductCard.vue';
import { useProductStore } from '@/stores/productStore';
import { useCartStore } from '@/stores/cartStore';
import { useWishlistStore } from '@/stores/wishlistStore';
import { useAuthStore } from '@/stores/authStore';
import { useToastStore } from '@/stores/toastStore';
import productService from '@/services/productService';

const route = useRoute();
const router = useRouter();
const productStore = useProductStore();
const cartStore = useCartStore();
const wishlistStore = useWishlistStore();
const authStore = useAuthStore();
const toast = useToastStore();

const activeImage = ref(null);
const activeTab = ref('benefits');
const qty = ref(1);
const adding = ref(false);

const packOptions = [
  { slug: 'safecell-body-lotion-pack-of-1', title: 'Pack of 1', ml: '300 ml', price: '399', badge: '36% OFF' },
  { slug: 'safecell-body-lotion-pack-of-2', title: 'Pack of 2', ml: '600 ml', price: '612', badge: 'Popular • 51% OFF' },
  { slug: 'safecell-body-lotion-pack-of-3', title: 'Pack of 3', ml: '900 ml', price: '799', badge: 'Best • 57% OFF' },
];

const tabs = [
  { id: 'benefits', label: 'Key Benefits' },
  { id: 'ingredients', label: '5 Actives & Ingredients' },
  { id: 'how_to_use', label: 'How to Use' },
  { id: 'description', label: 'Full Details' },
];

const showReviewForm = ref(false);
const submittingReview = ref(false);
const newReview = ref({ rating: 5, title: '', comment: '' });

const product = computed(() => productStore.currentProduct);
const isInWishlist = computed(() => (product.value ? wishlistStore.isInWishlist(product.value.id) : false));

const loadDetails = async () => {
  await productStore.fetchProductDetails(route.params.slug);
  activeImage.value = product.value?.thumbnail || product.value?.images?.[0]?.image || null;
  qty.value = 1;
  if (product.value) {
    document.title = `${product.value.name} | SafeCell`;
    const descTag = document.querySelector('meta[name="description"]');
    if (descTag && product.value.short_description) {
      descTag.setAttribute('content', product.value.short_description);
    }
  }
};

const handleAddToCart = async () => {
  if (!product.value) return;
  adding.value = true;
  const ok = await cartStore.addToCart(product.value.id, null, qty.value);
  adding.value = false;
  if (ok) {
    router.push('/cart');
  }
};

const handleBuyNow = async () => {
  if (!product.value) return;
  const ok = await cartStore.addToCart(product.value.id, null, qty.value);
  if (ok) {
    cartStore.closeDrawer();
    router.push('/checkout');
  }
};

const submitReview = async () => {
  if (!product.value) return;
  submittingReview.value = true;
  try {
    const res = await productService.submitProductReview(product.value.id, newReview.value);
    if (res.success) {
      toast.success('Thank you! Your review has been published.');
      showReviewForm.value = false;
      newReview.value = { rating: 5, title: '', comment: '' };
      await loadDetails();
    }
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not submit review.');
  } finally {
    submittingReview.value = false;
  }
};

watch(() => route.params.slug, () => {
  loadDetails();
  window.scrollTo({ top: 0, behavior: 'smooth' });
});

onMounted(() => {
  loadDetails();
});
</script>
