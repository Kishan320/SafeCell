<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    <!-- Breadcrumbs -->
    <nav class="flex items-center flex-wrap gap-2 text-xs text-[#726161] mb-6">
      <router-link to="/" class="hover:text-[#292323]">Home</router-link>
      <span>/</span>
      <router-link to="/shop" class="hover:text-[#292323]">Shop</router-link>
      <template v-if="product?.category">
        <span>/</span>
        <router-link :to="`/shop?category=${product.category.slug}`" class="hover:text-[#292323]">
          {{ product.category.name }}
        </router-link>
      </template>
      <span>/</span>
      <span class="text-[#292323] font-medium truncate max-w-xs">{{ product?.name }}</span>
    </nav>

    <!-- Loading State -->
    <div v-if="productStore.detailLoading" class="text-center py-32">
      <div class="w-12 h-12 border-2 border-[#F0E4E2] border-t-[#C77D87] rounded-full animate-spin mx-auto mb-4"></div>
      <p class="text-sm font-medium text-[#726161]">Formulating product details...</p>
    </div>

    <!-- Main Product Section -->
    <div v-else-if="product" class="space-y-14">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

        <!-- Left: Image Gallery (sticky, 5 cols) -->
        <div class="lg:col-span-5 space-y-3 lg:sticky lg:top-24">
          <!-- Main Display Image -->
          <div class="aspect-square bg-[#F7EEEB] rounded-xl p-8 flex items-center justify-center border border-[#F0E4E2] overflow-hidden relative">
            <img
              :src="activeImage || product.thumbnail || '/storage/def.png'"
              :alt="product.name"
              class="max-h-full max-w-full object-contain hover:scale-105 transition-transform duration-500"
            />
            <span
              v-if="product.discount_percentage > 0"
              class="absolute top-4 left-4 bg-[#FDF5F3] text-[#AD626D] text-[11px] font-medium px-2.5 py-1 rounded-full"
            >
              {{ product.discount_percentage }}% OFF
            </span>
          </div>

          <!-- Thumbnails -->
          <div v-if="product.images && product.images.length > 1" class="grid grid-cols-5 gap-3">
            <button
              v-for="img in product.images"
              :key="img.id"
              @click="activeImage = img.image"
              class="aspect-square rounded-lg bg-[#F9F2F0] p-2 border-2 transition-all flex items-center justify-center cursor-pointer"
              :class="activeImage === img.image ? 'border-[#C77D87]' : 'border-transparent opacity-75 hover:opacity-100'"
            >
              <img :src="img.image" :alt="product.name" class="max-h-full max-w-full object-contain" />
            </button>
          </div>
        </div>

        <!-- Right: Information & Buy Actions (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-[#F0E4E2] p-6 sm:p-8 space-y-6">
          <div>
            <div class="flex items-center justify-between gap-2 text-[11px] text-[#726161]">
              <span class="font-semibold uppercase tracking-[0.14em] text-[#AD626D]">
                {{ product.brand?.name || 'SafeCell Derma' }}
              </span>
              <span class="font-mono text-[11px]">
                {{ product.unit || 'Standard Volume' }}<template v-if="product.sku"> · SKU: {{ product.sku }}</template>
              </span>
            </div>

            <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] mt-2 leading-tight">
              {{ product.name }}
            </h1>

            <!-- Ratings -->
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 mt-3 text-xs text-[#726161]">
              <span class="inline-flex items-center gap-1.5 text-[#292323] font-semibold tabular-nums">
                <RatingStars :rating="product.rating || 5.0" :count="product.reviews_count || 0" />
              </span>
              <span>·</span>
              <a href="#reviews-section" class="hover:text-[#292323] underline cursor-pointer">
                Read {{ product.reviews_count || 0 }} reviews
              </a>
              <span>·</span>
              <span class="inline-flex items-center gap-1 text-[#26966F] font-medium">
                <BadgeCheck class="w-3.5 h-3.5" />
                Dermatologically Verified
              </span>
            </div>
          </div>

          <!-- Pricing Box -->
          <div class="py-4 border-y border-[#F0E4E2] flex flex-wrap items-baseline gap-x-3 gap-y-1">
            <span class="text-3xl font-semibold text-[#292323] tabular-nums">
              {{ product.formatted_final_price || ('₹' + Number(product.price).toFixed(2)) }}
            </span>
            <span v-if="product.discount > 0" class="text-base text-[#9A8989] line-through tabular-nums">
              {{ product.formatted_price }}
            </span>
            <span v-if="product.discount_percentage > 0" class="text-xs font-semibold text-[#26966F]">
              Save {{ product.discount_percentage }}%
            </span>
            <span class="text-xs text-[#726161] ml-auto font-medium">Inclusive of all taxes</span>
          </div>

          <!-- Short Description -->
          <p class="text-sm text-[#5C4E4E] leading-relaxed">
            {{ product.short_description || product.description }}
          </p>

          <!-- Attributes (Skin Type, Routine Step) -->
          <div class="grid grid-cols-2 gap-3 text-xs">
            <div class="bg-[#FFF9F7] p-3 rounded-lg border border-[#F0E4E2]">
              <span class="text-[#726161] font-medium block">Skin Type Target:</span>
              <span class="font-semibold text-[#292323]">{{ product.skin_type || 'All Skin Types' }}</span>
            </div>
            <div class="bg-[#FFF9F7] p-3 rounded-lg border border-[#F0E4E2]">
              <span class="text-[#726161] font-medium block">Routine Step:</span>
              <span class="font-semibold text-[#292323]">{{ product.routine_step || 'Treatment' }}</span>
            </div>
          </div>

          <!-- Variant Selector (if variants exist) -->
          <div v-if="product.variants && product.variants.length > 1" class="space-y-2.5">
            <p class="text-xs font-semibold text-[#292323]">
              Select Size:
              <span class="font-normal text-[#726161]">{{ selectedVariant?.variant_name }}</span>
            </p>
            <div class="flex flex-wrap gap-2">
              <button
                v-for="v in product.variants"
                :key="v.id"
                @click="selectedVariant = v"
                class="inline-flex items-center px-3.5 py-2 rounded-lg text-xs font-medium border transition-colors cursor-pointer"
                :class="selectedVariant?.id === v.id ? 'border-[#292323] bg-[#292323] text-white' : 'border-[#E4D3CF] bg-white text-[#292323] hover:border-[#C77D87]'"
              >
                {{ v.variant_name }} (₹{{ Number(v.price).toFixed(2) }})
              </button>
            </div>
          </div>

          <!-- Quantity & Purchase Actions -->
          <div class="space-y-3 pt-1">
            <div class="flex flex-wrap items-center gap-3">
              <!-- Qty Selector -->
              <div class="inline-flex items-center rounded-lg border border-[#E4D3CF] bg-white">
                <button
                  @click="qty = Math.max(1, qty - 1)"
                  aria-label="Decrease quantity"
                  class="w-10 h-11 flex items-center justify-center text-[#726161] hover:bg-[#F9F2F0] hover:text-[#292323] cursor-pointer transition-colors"
                >
                  <Minus class="w-4 h-4" />
                </button>
                <span class="w-10 text-center text-sm font-semibold text-[#292323] tabular-nums">{{ qty }}</span>
                <button
                  @click="qty++"
                  aria-label="Increase quantity"
                  class="w-10 h-11 flex items-center justify-center text-[#726161] hover:bg-[#F9F2F0] hover:text-[#292323] cursor-pointer transition-colors"
                >
                  <Plus class="w-4 h-4" />
                </button>
              </div>

              <!-- Add to Bag Button -->
              <button
                @click="handleAddToCart"
                :disabled="adding || product.stock <= 0"
                class="flex-1 py-3 px-6 rounded-lg bg-[#292323] text-white font-medium text-sm hover:bg-[#3F3636] transition-colors disabled:bg-[#F5E8E6] disabled:text-[#9A8989] disabled:cursor-not-allowed inline-flex items-center justify-center gap-2 cursor-pointer"
              >
                <ShoppingBag class="w-4 h-4" />
                <span>{{ adding ? 'Adding to Bag...' : (product.stock <= 0 ? 'Out of Stock' : 'Add to Bag') }}</span>
              </button>

              <!-- Wishlist Toggle -->
              <button
                @click="wishlistStore.toggleWishlist(product)"
                class="p-3 rounded-lg border border-[#E4D3CF] bg-white hover:border-[#C77D87] transition-colors cursor-pointer"
                :title="isInWishlist ? 'Remove from Wishlist' : 'Add to Wishlist'"
              >
                <Heart
                  class="w-5 h-5"
                  :class="isInWishlist ? 'fill-[#C77D87] text-[#C77D87]' : 'text-[#726161] hover:text-[#B26772]'"
                />
              </button>
            </div>

            <!-- Instant Buy Now Button -->
            <button
              @click="handleBuyNow"
              :disabled="product.stock <= 0"
              class="w-full py-3 px-6 rounded-lg bg-[#C77D87] text-white font-medium text-sm hover:bg-[#B26772] transition-colors disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
            >
              Buy It Now • Free Delivery
            </button>
          </div>

          <!-- Free Shipping & Guarantee Badges -->
          <div class="pt-4 border-t border-[#F0E4E2] grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-[#5C4E4E]">
            <div class="flex items-center gap-2">
              <Truck class="w-4 h-4 text-[#C77D87] shrink-0" />
              <span>Free Express Delivery above ₹499</span>
            </div>
            <div class="flex items-center gap-2">
              <Banknote class="w-4 h-4 text-[#C77D87] shrink-0" />
              <span>Cash on Delivery Available</span>
            </div>
            <div class="flex items-center gap-2">
              <Sparkles class="w-4 h-4 text-[#C77D87] shrink-0" />
              <span>7-Day Satisfaction Guarantee</span>
            </div>
            <div class="flex items-center gap-2">
              <FlaskConical class="w-4 h-4 text-[#C77D87] shrink-0" />
              <span>Batch Tested for Efficacy</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Tabbed Formula Information Section -->
      <div class="bg-white rounded-2xl border border-[#F0E4E2] overflow-hidden">
        <!-- Tabs Header -->
        <div class="flex items-center gap-1 overflow-x-auto border-b border-[#F0E4E2] px-4 pt-3 bg-[#FCF8F6]">
          <button
            v-for="tab in tabs"
            :key="tab.id"
            @click="activeTab = tab.id"
            class="px-4 py-2.5 text-sm font-medium whitespace-nowrap border-b-2 transition-colors cursor-pointer"
            :class="activeTab === tab.id ? 'border-[#C77D87] text-[#292323]' : 'border-transparent text-[#726161] hover:text-[#292323]'"
          >
            {{ tab.label }}
          </button>
        </div>

        <!-- Tab Contents -->
        <div class="p-6 sm:p-8 text-sm text-[#5C4E4E] leading-relaxed">
          <div v-if="activeTab === 'benefits'" class="whitespace-pre-line space-y-3">
            <h4 class="font-serif text-2xl font-semibold text-[#292323]">Proven Clinical Results</h4>
            <p>{{ product.key_benefits || 'Formulated with bio-compatible lipids for long-lasting barrier resilience and cellular glow.' }}</p>
          </div>

          <div v-else-if="activeTab === 'ingredients'" class="space-y-3">
            <h4 class="font-serif text-2xl font-semibold text-[#292323]">Transparent Formulation</h4>
            <p class="font-mono text-xs bg-[#FFF9F7] p-4 rounded-xl border border-[#F0E4E2] leading-relaxed">
              {{ product.ingredients || 'Aqua, Glycerin, Ceramide NP, Sodium Hyaluronate, Tocopherol, Centella Asiatica Extract.' }}
            </p>
            <p class="text-xs text-[#726161]">
              Free of parabens, sulfates, artificial dyes, phthalates, and synthetic fragrance.
            </p>
          </div>

          <div v-else-if="activeTab === 'how_to_use'" class="space-y-3">
            <h4 class="font-serif text-2xl font-semibold text-[#292323]">Application Ritual</h4>
            <p>{{ product.how_to_use || 'Dispense 3-4 drops onto clean palms and press gently across face and neck morning and evening. Follow with moisturizer.' }}</p>
          </div>

          <div v-else-if="activeTab === 'description'" class="whitespace-pre-line space-y-3">
            <h4 class="font-serif text-2xl font-semibold text-[#292323]">Full Scientific Details</h4>
            <p>{{ product.description }}</p>
          </div>
        </div>
      </div>

      <!-- Customer Reviews & Submission Section -->
      <section id="reviews-section" class="bg-white rounded-2xl border border-[#F0E4E2] p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-[#F0E4E2] gap-4">
          <div>
            <h3 class="font-serif text-2xl font-semibold text-[#292323]">Verified Customer Reviews</h3>
            <div class="flex items-center gap-2 mt-1.5">
              <RatingStars :rating="product.rating || 5.0" :show-count="false" />
              <span class="text-sm font-semibold text-[#292323] tabular-nums">{{ Number(product.rating || 5.0).toFixed(1) }} out of 5</span>
              <span class="text-xs text-[#726161] tabular-nums">({{ product.reviews_count || 0 }} reviews)</span>
            </div>
          </div>

          <button
            @click="showReviewForm = !showReviewForm"
            class="px-6 py-2.5 rounded-lg border border-[#C77D87] text-[#AD626D] text-xs font-medium hover:bg-[#C77D87] hover:text-white transition-colors cursor-pointer"
          >
            {{ showReviewForm ? 'Cancel Review' : 'Write a Review' }}
          </button>
        </div>

        <!-- Write Review Form -->
        <div v-if="showReviewForm" class="mt-6 p-6 rounded-xl bg-[#FFF9F7] border border-[#F0E4E2]">
          <h4 class="font-serif text-lg font-semibold text-[#292323] mb-4">Leave Your Review</h4>

          <div v-if="!authStore.isAuthenticated" class="text-xs text-[#726161]">
            Please <router-link to="/login" class="underline font-semibold text-[#AD626D]">sign in</router-link> to submit a verified product review.
          </div>

          <form v-else @submit.prevent="submitReview" class="space-y-4">
            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Your Rating:</label>
              <select v-model="newReview.rating" class="text-xs font-medium p-2.5 bg-white rounded-lg border border-[#E4D3CF] text-[#292323] focus:outline-none focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 transition cursor-pointer">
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
                placeholder="e.g. Cleared my redness in 3 days!"
                class="w-full text-xs px-3.5 py-2.5 bg-white rounded-lg border border-[#E4D3CF] outline-none text-[#292323] placeholder-[#9A8989] focus:outline-none focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 transition"
              />
            </div>

            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Your Feedback &amp; Experience:</label>
              <textarea
                v-model="newReview.comment"
                required
                rows="4"
                placeholder="Share your experience regarding texture, absorption, and results..."
                class="w-full text-xs px-3.5 py-2.5 bg-white rounded-lg border border-[#E4D3CF] outline-none text-[#292323] placeholder-[#9A8989] focus:outline-none focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 transition resize-y"
              ></textarea>
            </div>

            <button
              type="submit"
              :disabled="submittingReview"
              class="px-6 py-2.5 rounded-lg bg-[#292323] text-white font-medium text-xs hover:bg-[#3F3636] transition-colors disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
            >
              {{ submittingReview ? 'Submitting...' : 'Submit Review' }}
            </button>
          </form>
        </div>

        <!-- Reviews List -->
        <div class="mt-8 space-y-4">
          <article
            v-for="rev in product.reviews"
            :key="rev.id"
            class="rounded-xl bg-white border border-[#F0E4E2] p-5 space-y-2.5"
          >
            <div class="flex flex-wrap items-center justify-between gap-2">
              <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-full bg-[#F5E8E6] text-[#AD626D] flex items-center justify-center font-semibold text-xs">
                  {{ rev.user?.name?.charAt(0) || 'U' }}
                </span>
                <span class="text-xs font-semibold text-[#292323]">{{ rev.user?.name || 'Verified Customer' }}</span>
                <span class="inline-flex items-center gap-1 text-[10px] font-medium bg-[#EAF6F1] text-[#26966F] px-2.5 py-0.5 rounded-full">
                  <CheckCircle2 class="w-3 h-3" />
                  Verified Buyer
                </span>
              </div>
              <span class="text-xs text-[#726161] tabular-nums">{{ new Date(rev.created_at).toLocaleDateString() }}</span>
            </div>

            <div class="my-1">
              <RatingStars :rating="rev.rating" :show-count="false" />
            </div>

            <h5 v-if="rev.title" class="font-serif text-base font-semibold text-[#292323] mt-1">{{ rev.title }}</h5>
            <p class="text-sm text-[#5C4E4E] mt-1 leading-relaxed">{{ rev.comment }}</p>
          </article>

          <div v-if="!product.reviews || product.reviews.length === 0" class="text-center py-6 text-xs text-[#726161]">
            No reviews yet. Be the first to share your experience with this SafeCell formulation!
          </div>
        </div>
      </section>

      <!-- Related Formulations Section -->
      <section v-if="productStore.relatedProducts.length > 0">
        <div class="mb-6">
          <p class="text-[11px] font-medium tracking-[0.14em] uppercase text-[#AD626D]">Routine Synergy</p>
          <h3 class="font-serif text-2xl sm:text-3xl font-semibold text-[#292323] mt-1">Pairs Well With</h3>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <ProductCard
            v-for="rel in productStore.relatedProducts"
            :key="rel.id"
            :product="rel"
            @quick-view="activeImage = null; productStore.fetchProductDetails(rel.slug)"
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
const selectedVariant = ref(null);
const qty = ref(1);
const adding = ref(false);

// Presentational only: tab metadata for the info tabs
const tabs = [
  { id: 'benefits', label: 'Key Benefits' },
  { id: 'ingredients', label: 'Full Ingredients' },
  { id: 'how_to_use', label: 'How to Use' },
  { id: 'description', label: 'Full Scientific Details' },
];

const showReviewForm = ref(false);
const submittingReview = ref(false);
const newReview = ref({
  rating: 5,
  title: '',
  comment: '',
});

const product = computed(() => productStore.currentProduct);
const isInWishlist = computed(() => {
  return product.value ? wishlistStore.isInWishlist(product.value.id) : false;
});

const loadDetails = () => {
  productStore.fetchProductDetails(route.params.slug);
  activeImage.value = null;
  qty.value = 1;
};

const handleAddToCart = async () => {
  if (!product.value) return;
  adding.value = true;
  await cartStore.addToCart(product.value.id, selectedVariant.value?.id, qty.value);
  adding.value = false;
};

const handleBuyNow = async () => {
  if (!product.value) return;
  await cartStore.addToCart(product.value.id, selectedVariant.value?.id, qty.value);
  cartStore.closeDrawer();
  router.push('/checkout');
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
      // Refresh details
      productStore.fetchProductDetails(route.params.slug);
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
