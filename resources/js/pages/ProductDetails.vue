<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Breadcrumbs -->
    <div class="flex items-center space-x-2 text-xs text-muted-foreground mb-6 font-medium">
      <router-link to="/" class="hover:text-foreground">Home</router-link>
      <span>/</span>
      <router-link to="/shop" class="hover:text-foreground">Shop</router-link>
      <span>/</span>
      <router-link
        v-if="product?.category"
        :to="`/shop?category=${product.category.slug}`"
        class="hover:text-foreground"
      >
        {{ product.category.name }}
      </router-link>
      <span v-if="product?.category">/</span>
      <span class="text-foreground font-semibold truncate max-w-xs">{{ product?.name }}</span>
    </div>

    <!-- Loading State -->
    <div v-if="productStore.detailLoading" class="text-center py-32">
      <div class="w-12 h-12 border-3 border-border border-t-primary rounded-full animate-spin mx-auto mb-4"></div>
      <p class="text-sm font-medium text-muted-foreground">Formulating product details...</p>
    </div>

    <!-- Main Product Section -->
    <div v-else-if="product" class="space-y-16">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

        <!-- Left: Image Gallery (5 cols) -->
        <div class="lg:col-span-5 space-y-4">
          <!-- Main Display Image -->
          <div class="aspect-square bg-card rounded-xl p-8 flex items-center justify-center border border-border shadow-sm overflow-hidden relative">
            <img
              :src="activeImage || product.thumbnail || '/storage/def.png'"
              :alt="product.name"
              class="max-h-full max-w-full object-contain hover:scale-105 transition-transform duration-500"
            />
            <span
              v-if="product.discount_percentage > 0"
              class="absolute top-4 left-4 bg-secondary text-secondary-foreground text-xs font-bold px-3 py-1 rounded-full uppercase"
            >
              {{ product.discount_percentage }}% OFF
            </span>
          </div>

          <!-- Thumbnails -->
          <div v-if="product.images && product.images.length > 1" class="flex space-x-3 overflow-x-auto pb-2">
            <button
              v-for="img in product.images"
              :key="img.id"
              @click="activeImage = img.image"
              class="w-20 h-20 rounded-lg bg-card p-2 border-2 transition-all flex items-center justify-center flex-shrink-0"
              :class="activeImage === img.image ? 'border-primary' : 'border-border hover:border-primary/40'"
            >
              <img :src="img.image" :alt="product.name" class="max-h-full max-w-full object-contain" />
            </button>
          </div>
        </div>

        <!-- Right: Information & Buy Actions (7 cols) -->
        <div class="lg:col-span-7 space-y-6">
          <div>
            <div class="flex items-center space-x-2 text-xs uppercase tracking-wider text-muted-foreground font-semibold">
              <span>{{ product.brand?.name || 'SafeCell Derma' }}</span>
              <span>•</span>
              <span>{{ product.unit || 'Standard Volume' }}</span>
              <span v-if="product.sku">• SKU: {{ product.sku }}</span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-bold text-foreground mt-2 leading-tight">
              {{ product.name }}
            </h1>

            <!-- Ratings -->
            <div class="flex items-center space-x-3 mt-3">
              <RatingStars :rating="product.rating || 5.0" :count="product.reviews_count || 0" />
              <a href="#reviews-section" class="text-xs text-muted-foreground hover:underline">
                Read {{ product.reviews_count || 0 }} reviews
              </a>
              <span class="text-border">|</span>
              <span class="text-xs text-positive font-medium">✓ Dermatologically Verified</span>
            </div>
          </div>

          <!-- Pricing Box -->
          <div class="bg-muted/50 p-4 rounded-xl border border-border flex items-baseline space-x-3">
            <span class="text-3xl font-bold text-foreground">
              {{ product.formatted_final_price || ('₹' + Number(product.price).toFixed(2)) }}
            </span>
            <span v-if="product.discount > 0" class="text-base text-muted-foreground line-through">
              {{ product.formatted_price }}
            </span>
            <span v-if="product.discount_percentage > 0" class="text-xs font-bold text-secondary-foreground bg-secondary px-2.5 py-1 rounded-full">
              Save {{ product.discount_percentage }}%
            </span>
            <span class="text-xs text-muted-foreground ml-auto font-medium">Inclusive of all taxes</span>
          </div>

          <!-- Short Description -->
          <p class="text-sm text-muted-foreground leading-relaxed">
            {{ product.short_description || product.description }}
          </p>

          <!-- Attributes (Skin Type, Routine Step) -->
          <div class="grid grid-cols-2 gap-3 text-xs">
            <div class="bg-card p-3 rounded-lg border border-border">
              <span class="text-muted-foreground font-medium block">Skin Type Target:</span>
              <span class="font-bold text-foreground">{{ product.skin_type || 'All Skin Types' }}</span>
            </div>
            <div class="bg-card p-3 rounded-lg border border-border">
              <span class="text-muted-foreground font-medium block">Routine Step:</span>
              <span class="font-bold text-foreground">{{ product.routine_step || 'Treatment' }}</span>
            </div>
          </div>

          <!-- Variant Selector (if variants exist) -->
          <div v-if="product.variants && product.variants.length > 1" class="space-y-2">
            <label class="text-xs font-bold text-foreground uppercase tracking-wider">Select Size:</label>
            <div class="flex space-x-3">
              <button
                v-for="v in product.variants"
                :key="v.id"
                @click="selectedVariant = v"
                class="px-4 py-2 rounded-lg text-xs font-semibold border transition"
                :class="selectedVariant?.id === v.id ? 'border-primary bg-primary text-primary-foreground' : 'border-border bg-card text-foreground hover:border-primary/40'"
              >
                {{ v.variant_name }} (₹{{ Number(v.price).toFixed(2) }})
              </button>
            </div>
          </div>

          <!-- Quantity & Purchase Actions -->
          <div class="space-y-3 pt-2">
            <div class="flex items-center space-x-4">
              <!-- Qty Selector -->
              <div class="flex items-center border border-border rounded-lg bg-card px-3 py-1.5 shadow-xs">
                <button
                  @click="qty = Math.max(1, qty - 1)"
                  class="w-6 h-6 flex items-center justify-center text-muted-foreground hover:text-foreground font-bold"
                >
                  -
                </button>
                <span class="px-4 text-sm font-bold text-foreground">{{ qty }}</span>
                <button
                  @click="qty++"
                  class="w-6 h-6 flex items-center justify-center text-muted-foreground hover:text-foreground font-bold"
                >
                  +
                </button>
              </div>

              <!-- Add to Bag Button -->
              <button
                @click="handleAddToCart"
                :disabled="adding || product.stock <= 0"
                class="flex-1 py-3.5 px-6 rounded-lg bg-primary text-primary-foreground font-semibold text-sm hover:bg-primary/90 transition shadow-lg disabled:bg-muted disabled:text-muted-foreground flex items-center justify-center space-x-2"
              >
                <span>{{ adding ? 'Adding to Bag...' : (product.stock <= 0 ? 'Out of Stock' : 'Add to Bag') }}</span>
              </button>

              <!-- Wishlist Toggle -->
              <button
                @click="wishlistStore.toggleWishlist(product)"
                class="p-3.5 rounded-lg border border-border bg-card hover:bg-muted transition"
                :title="isInWishlist ? 'Remove from Wishlist' : 'Add to Wishlist'"
              >
                <svg
                  class="w-5 h-5"
                  :class="isInWishlist ? 'text-danger fill-current' : 'text-muted-foreground hover:text-foreground'"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                >
                  <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
              </button>
            </div>

            <!-- Instant Buy Now Button -->
            <button
              @click="handleBuyNow"
              :disabled="product.stock <= 0"
              class="w-full py-3 px-6 rounded-lg bg-secondary text-secondary-foreground font-bold text-sm hover:bg-secondary/90 transition shadow-md disabled:opacity-50"
            >
              Buy It Now • Free Delivery
            </button>
          </div>

          <!-- Free Shipping & Guarantee Badges -->
          <div class="pt-4 border-t border-border grid grid-cols-2 gap-4 text-xs text-muted-foreground">
            <div class="flex items-center space-x-2">
              <span class="text-base">🚚</span>
              <span>Free Express Delivery above ₹499</span>
            </div>
            <div class="flex items-center space-x-2">
              <span class="text-base">💵</span>
              <span>Cash on Delivery Available</span>
            </div>
            <div class="flex items-center space-x-2">
              <span class="text-base">✨</span>
              <span>7-Day Satisfaction Guarantee</span>
            </div>
            <div class="flex items-center space-x-2">
              <span class="text-base">🔬</span>
              <span>Batch Tested for Efficacy</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Tabbed Formula Information Section -->
      <div class="bg-card rounded-xl p-6 sm:p-10 border border-border shadow-xs">
        <!-- Tabs Header -->
        <div class="flex space-x-4 border-b border-border pb-4 overflow-x-auto text-sm font-semibold">
          <button
            @click="activeTab = 'benefits'"
            class="pb-2 border-b-2 transition whitespace-nowrap"
            :class="activeTab === 'benefits' ? 'border-foreground text-foreground font-bold' : 'border-transparent text-muted-foreground hover:text-foreground'"
          >
            Key Benefits
          </button>
          <button
            @click="activeTab = 'ingredients'"
            class="pb-2 border-b-2 transition whitespace-nowrap"
            :class="activeTab === 'ingredients' ? 'border-foreground text-foreground font-bold' : 'border-transparent text-muted-foreground hover:text-foreground'"
          >
            Full Ingredients
          </button>
          <button
            @click="activeTab = 'how_to_use'"
            class="pb-2 border-b-2 transition whitespace-nowrap"
            :class="activeTab === 'how_to_use' ? 'border-foreground text-foreground font-bold' : 'border-transparent text-muted-foreground hover:text-foreground'"
          >
            How to Use
          </button>
          <button
            @click="activeTab = 'description'"
            class="pb-2 border-b-2 transition whitespace-nowrap"
            :class="activeTab === 'description' ? 'border-foreground text-foreground font-bold' : 'border-transparent text-muted-foreground hover:text-foreground'"
          >
            Full Scientific Details
          </button>
        </div>

        <!-- Tab Contents -->
        <div class="pt-6 text-sm text-muted-foreground leading-relaxed">
          <div v-if="activeTab === 'benefits'" class="whitespace-pre-line">
            <h4 class="text-lg font-bold text-foreground mb-2">Proven Clinical Results</h4>
            <p>{{ product.key_benefits || 'Formulated with bio-compatible lipids for long-lasting barrier resilience and cellular glow.' }}</p>
          </div>

          <div v-else-if="activeTab === 'ingredients'">
            <h4 class="text-lg font-bold text-foreground mb-2">Transparent Formulation</h4>
            <p class="font-mono text-xs bg-muted p-4 rounded-lg border border-border leading-relaxed">
              {{ product.ingredients || 'Aqua, Glycerin, Ceramide NP, Sodium Hyaluronate, Tocopherol, Centella Asiatica Extract.' }}
            </p>
            <p class="text-xs text-muted-foreground mt-2">
              Free of parabens, sulfates, artificial dyes, phthalates, and synthetic fragrance.
            </p>
          </div>

          <div v-else-if="activeTab === 'how_to_use'">
            <h4 class="text-lg font-bold text-foreground mb-2">Application Ritual</h4>
            <p>{{ product.how_to_use || 'Dispense 3-4 drops onto clean palms and press gently across face and neck morning and evening. Follow with moisturizer.' }}</p>
          </div>

          <div v-else-if="activeTab === 'description'" class="whitespace-pre-line">
            {{ product.description }}
          </div>
        </div>
      </div>

      <!-- Customer Reviews & Submission Section -->
      <section id="reviews-section" class="bg-card rounded-xl p-6 sm:p-10 border border-border">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-border gap-4">
          <div>
            <h3 class="text-xl font-bold text-foreground">Verified Customer Reviews</h3>
            <div class="flex items-center space-x-2 mt-1">
              <RatingStars :rating="product.rating || 5.0" :show-count="false" />
              <span class="text-sm font-bold text-foreground">{{ Number(product.rating || 5.0).toFixed(1) }} out of 5</span>
              <span class="text-xs text-muted-foreground">({{ product.reviews_count || 0 }} reviews)</span>
            </div>
          </div>

          <button
            @click="showReviewForm = !showReviewForm"
            class="px-6 py-2.5 rounded-lg border border-primary text-primary text-xs font-bold hover:bg-primary hover:text-primary-foreground transition"
          >
            {{ showReviewForm ? 'Cancel Review' : 'Write a Review' }}
          </button>
        </div>

        <!-- Write Review Form -->
        <div v-if="showReviewForm" class="mt-6 p-6 rounded-xl bg-muted border border-border">
          <h4 class="text-base font-bold text-foreground mb-4">Leave Your Review</h4>

          <div v-if="!authStore.isAuthenticated" class="text-xs text-muted-foreground">
            Please <router-link to="/login" class="underline font-bold text-foreground">sign in</router-link> to submit a verified product review.
          </div>

          <form v-else @submit.prevent="submitReview" class="space-y-4">
            <div>
              <label class="block text-xs font-bold text-foreground mb-1">Your Rating:</label>
              <select v-model="newReview.rating" class="text-xs font-semibold p-2 bg-card rounded-lg border border-border text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30">
                <option value="5">5 Stars - Outstanding</option>
                <option value="4">4 Stars - Very Good</option>
                <option value="3">3 Stars - Average</option>
                <option value="2">2 Stars - Below Expectation</option>
                <option value="1">1 Star - Poor</option>
              </select>
            </div>

            <div>
              <label class="block text-xs font-bold text-foreground mb-1">Review Title:</label>
              <input
                v-model="newReview.title"
                type="text"
                placeholder="e.g. Cleared my redness in 3 days!"
                class="w-full text-xs p-2.5 bg-card rounded-lg border border-border outline-none text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-foreground mb-1">Your Feedback & Experience:</label>
              <textarea
                v-model="newReview.comment"
                required
                rows="4"
                placeholder="Share your experience regarding texture, absorption, and results..."
                class="w-full text-xs p-2.5 bg-card rounded-lg border border-border outline-none text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
              ></textarea>
            </div>

            <button
              type="submit"
              :disabled="submittingReview"
              class="px-6 py-2.5 rounded-lg bg-primary text-primary-foreground font-semibold text-xs hover:bg-primary/90 transition"
            >
              {{ submittingReview ? 'Submitting...' : 'Submit Review' }}
            </button>
          </form>
        </div>

        <!-- Reviews List -->
        <div class="mt-8 space-y-6">
          <div
            v-for="rev in product.reviews"
            :key="rev.id"
            class="pb-6 border-b border-border last:border-0"
          >
            <div class="flex items-center justify-between mb-1">
              <div class="flex items-center space-x-2">
                <span class="w-7 h-7 rounded-full bg-secondary text-secondary-foreground flex items-center justify-center font-bold text-xs">
                  {{ rev.user?.name?.charAt(0) || 'U' }}
                </span>
                <span class="text-xs font-bold text-foreground">{{ rev.user?.name || 'Verified Customer' }}</span>
                <span class="text-[10px] bg-positive-bg text-positive font-semibold px-2.5 py-0.5 rounded-full">Verified Buyer</span>
              </div>
              <span class="text-xs text-muted-foreground">{{ new Date(rev.created_at).toLocaleDateString() }}</span>
            </div>

            <div class="my-1.5">
              <RatingStars :rating="rev.rating" :show-count="false" />
            </div>

            <h5 v-if="rev.title" class="text-xs font-bold text-foreground mt-1">{{ rev.title }}</h5>
            <p class="text-xs text-muted-foreground mt-1 leading-relaxed">{{ rev.comment }}</p>
          </div>

          <div v-if="!product.reviews || product.reviews.length === 0" class="text-center py-6 text-xs text-muted-foreground">
            No reviews yet. Be the first to share your experience with this SafeCell formulation!
          </div>
        </div>
      </section>

      <!-- Related Formulations Section -->
      <section v-if="productStore.relatedProducts.length > 0">
        <h3 class="text-xl font-bold text-foreground mb-6">Pairs Well With (Routine Synergy)</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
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
