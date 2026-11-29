<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Header Title & Breadcrumb -->
    <div class="mb-8">
      <div class="flex items-center space-x-2 text-xs text-muted-foreground mb-2 font-medium">
        <router-link to="/" class="hover:text-foreground">Home</router-link>
        <span>/</span>
        <span class="text-foreground font-semibold">Shop Formulations</span>
      </div>
      <h1 class="text-2xl sm:text-3xl font-bold text-foreground">
        {{ pageTitle }}
      </h1>
      <p class="text-xs sm:text-sm text-muted-foreground mt-1 max-w-xl">
        Explore our complete library of cellular barrier repair serums, mineral sunscreens, and dermatological essentials.
      </p>
    </div>

    <!-- Filter & Sort Top Controls Bar -->
    <div class="bg-card p-4 rounded-xl border border-border mb-8 flex flex-wrap items-center justify-between gap-4 shadow-xs">

      <!-- Quick Category Pills -->
      <div class="flex items-center space-x-2 overflow-x-auto pb-1 sm:pb-0 max-w-full">
        <button
          @click="selectCategory('')"
          class="px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition"
          :class="!selectedCategory ? 'bg-primary text-primary-foreground' : 'bg-muted text-foreground hover:bg-primary/10'"
        >
          All ({{ productStore.pagination.total }})
        </button>
        <button
          v-for="cat in categoryStore.categories"
          :key="cat.id"
          @click="selectCategory(cat.slug)"
          class="px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition"
          :class="selectedCategory === cat.slug ? 'bg-primary text-primary-foreground' : 'bg-muted text-foreground hover:bg-primary/10'"
        >
          {{ cat.name }}
        </button>
      </div>

      <!-- Sort Dropdown -->
      <div class="flex items-center space-x-2 ml-auto">
        <label class="text-xs text-muted-foreground font-medium">Sort By:</label>
        <select
          v-model="sortOption"
          @change="handleSortChange"
          class="text-xs font-semibold bg-card border border-border rounded-lg px-3 py-1.5 outline-none focus:outline-none focus:ring-2 focus:ring-primary/30"
        >
          <option value="newest">Newest Launches</option>
          <option value="popular">Best Sellers</option>
          <option value="price_low">Price: Low to High</option>
          <option value="price_high">Price: High to Low</option>
          <option value="rating">Top Rated</option>
        </select>
      </div>
    </div>

    <!-- Active Filters & Clear All -->
    <div v-if="hasActiveFilters" class="flex flex-wrap items-center gap-2 mb-6 text-xs">
      <span class="text-muted-foreground font-semibold">Active Filters:</span>
      <span v-if="searchKeyword" class="px-2.5 py-1 rounded-full bg-secondary text-secondary-foreground font-medium flex items-center space-x-1">
        <span>Search: "{{ searchKeyword }}"</span>
        <button @click="clearSearch" class="ml-1 hover:font-bold">✕</button>
      </span>
      <span v-if="selectedCategory" class="px-2.5 py-1 rounded-full bg-secondary text-secondary-foreground font-medium flex items-center space-x-1">
        <span>Category: {{ selectedCategory }}</span>
        <button @click="selectCategory('')" class="ml-1 hover:font-bold">✕</button>
      </span>
      <span v-if="selectedRoutine" class="px-2.5 py-1 rounded-full bg-secondary text-secondary-foreground font-medium flex items-center space-x-1">
        <span>Step: {{ selectedRoutine }}</span>
        <button @click="selectRoutine('')" class="ml-1 hover:font-bold">✕</button>
      </span>
      <button @click="clearAllFilters" class="text-muted-foreground hover:text-foreground underline text-xs font-semibold ml-2">
        Clear All
      </button>
    </div>

    <!-- Main Content Layout (Sidebar + Products Grid) -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

      <!-- Sidebar Filters -->
      <aside class="hidden lg:block space-y-6 bg-card p-6 rounded-xl border border-border h-fit">

        <!-- Search within Catalog -->
        <div>
          <h4 class="text-sm font-bold text-foreground uppercase tracking-wider mb-2">Search</h4>
          <div class="flex items-center border border-border rounded-lg px-3 py-2 bg-card">
            <input
              v-model="searchKeyword"
              @keyup.enter="applyFilters"
              placeholder="e.g. Niacinamide, SPF"
              class="w-full bg-transparent text-xs outline-none text-foreground placeholder:text-muted-foreground"
            />
            <button @click="applyFilters" class="text-muted-foreground hover:text-foreground text-xs font-bold">
              🔍
            </button>
          </div>
        </div>

        <!-- Routine Step -->
        <div class="border-t border-border pt-5">
          <h4 class="text-sm font-bold text-foreground uppercase tracking-wider mb-3">Routine Step</h4>
          <div class="space-y-1.5 text-xs text-muted-foreground">
            <label
              v-for="step in ['Cleanse', 'Tone', 'Treat', 'Moisturize', 'Protect', 'Body Care']"
              :key="step"
              class="flex items-center space-x-2 cursor-pointer hover:text-foreground"
            >
              <input
                type="radio"
                name="routine"
                :value="step"
                v-model="selectedRoutine"
                @change="applyFilters"
                class="accent-primary"
              />
              <span>{{ step }}</span>
            </label>
          </div>
        </div>

        <!-- Skin Type Target -->
        <div class="border-t border-border pt-5">
          <h4 class="text-sm font-bold text-foreground uppercase tracking-wider mb-3">Skin Type Target</h4>
          <div class="space-y-1.5 text-xs text-muted-foreground">
            <label
              v-for="type in ['All Skin Types', 'Sensitive', 'Dry', 'Oily', 'Combination']"
              :key="type"
              class="flex items-center space-x-2 cursor-pointer hover:text-foreground"
            >
              <input
                type="radio"
                name="skin_type"
                :value="type"
                v-model="selectedSkinType"
                @change="applyFilters"
                class="accent-primary"
              />
              <span>{{ type }}</span>
            </label>
          </div>
        </div>

        <!-- Reset Button -->
        <button
          @click="clearAllFilters"
          class="w-full py-2.5 rounded-lg border border-border text-foreground text-xs font-semibold hover:bg-muted transition"
        >
          Reset All Filters
        </button>
      </aside>

      <!-- Products Grid -->
      <div class="lg:col-span-3">
        <!-- Loading State -->
        <div v-if="productStore.loading" class="text-center py-20">
          <div class="w-10 h-10 border-2 border-border border-t-primary rounded-full animate-spin mx-auto mb-3"></div>
          <p class="text-xs text-muted-foreground font-medium">Retrieving formulas from SafeCell database...</p>
        </div>

        <!-- Empty State -->
        <div v-else-if="productStore.products.length === 0" class="text-center py-20 bg-card rounded-xl border border-border p-8">
          <div class="w-16 h-16 rounded-full bg-muted flex items-center justify-center mx-auto text-muted-foreground text-2xl mb-3">
            🔍
          </div>
          <h3 class="text-lg font-bold text-foreground">No formulations found</h3>
          <p class="text-xs text-muted-foreground mt-1 max-w-sm mx-auto">
            Try adjusting your search criteria or resetting filters to see our full skincare catalog.
          </p>
          <button
            @click="clearAllFilters"
            class="mt-4 px-6 py-2 rounded-lg bg-primary text-primary-foreground text-xs font-semibold hover:bg-primary/90 transition"
          >
            Clear Filters
          </button>
        </div>

        <!-- Product Grid -->
        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <ProductCard
            v-for="product in productStore.products"
            :key="product.id"
            :product="product"
            @quick-view="$emit('open-quick-view', $event)"
          />
        </div>

        <!-- Pagination -->
        <div
          v-if="productStore.pagination.lastPage > 1"
          class="mt-12 flex justify-center items-center space-x-2"
        >
          <button
            :disabled="productStore.pagination.currentPage <= 1"
            @click="goToPage(productStore.pagination.currentPage - 1)"
            class="px-3 py-1.5 rounded-lg border border-border text-xs font-semibold disabled:opacity-30"
          >
            Previous
          </button>

          <button
            v-for="p in productStore.pagination.lastPage"
            :key="p"
            @click="goToPage(p)"
            class="w-8 h-8 rounded-lg text-xs font-bold transition"
            :class="p === productStore.pagination.currentPage ? 'bg-primary text-primary-foreground' : 'border border-border text-foreground hover:bg-muted'"
          >
            {{ p }}
          </button>

          <button
            :disabled="productStore.pagination.currentPage >= productStore.pagination.lastPage"
            @click="goToPage(productStore.pagination.currentPage + 1)"
            class="px-3 py-1.5 rounded-lg border border-border text-xs font-semibold disabled:opacity-30"
          >
            Next
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import ProductCard from '@/components/common/ProductCard.vue';
import { useProductStore } from '@/stores/productStore';
import { useCategoryStore } from '@/stores/categoryStore';

defineEmits(['open-quick-view']);

const route = useRoute();
const router = useRouter();
const productStore = useProductStore();
const categoryStore = useCategoryStore();

const searchKeyword = ref(route.query.search || '');
const selectedCategory = ref(route.query.category || '');
const selectedRoutine = ref(route.query.routine_step || '');
const selectedSkinType = ref(route.query.skin_type || '');
const sortOption = ref(route.query.sort || 'newest');

const pageTitle = computed(() => {
  if (selectedCategory.value) {
    const found = categoryStore.categories.find(c => c.slug === selectedCategory.value);
    if (found) return found.name;
  }
  if (searchKeyword.value) {
    return `Search: "${searchKeyword.value}"`;
  }
  return 'All SafeCell Formulations';
});

const hasActiveFilters = computed(() => {
  return searchKeyword.value || selectedCategory.value || selectedRoutine.value || selectedSkinType.value;
});

const loadFilteredProducts = () => {
  productStore.fetchProducts({
    search: searchKeyword.value,
    category: selectedCategory.value,
    routine_step: selectedRoutine.value,
    skin_type: selectedSkinType.value,
    sort: sortOption.value,
    page: 1,
  });
};

const selectCategory = (slug) => {
  selectedCategory.value = slug;
  applyFilters();
};

const selectRoutine = (step) => {
  selectedRoutine.value = step;
  applyFilters();
};

const clearSearch = () => {
  searchKeyword.value = '';
  applyFilters();
};

const handleSortChange = () => {
  applyFilters();
};

const applyFilters = () => {
  const query = {};
  if (searchKeyword.value) query.search = searchKeyword.value;
  if (selectedCategory.value) query.category = selectedCategory.value;
  if (selectedRoutine.value) query.routine_step = selectedRoutine.value;
  if (selectedSkinType.value) query.skin_type = selectedSkinType.value;
  if (sortOption.value !== 'newest') query.sort = sortOption.value;

  router.push({ path: '/shop', query });
  loadFilteredProducts();
};

const clearAllFilters = () => {
  searchKeyword.value = '';
  selectedCategory.value = '';
  selectedRoutine.value = '';
  selectedSkinType.value = '';
  sortOption.value = 'newest';
  router.push('/shop');
  loadFilteredProducts();
};

const goToPage = (page) => {
  productStore.fetchProducts({
    search: searchKeyword.value,
    category: selectedCategory.value,
    routine_step: selectedRoutine.value,
    skin_type: selectedSkinType.value,
    sort: sortOption.value,
    page,
  });
  window.scrollTo({ top: 0, behavior: 'smooth' });
};

watch(() => route.query, (newQuery) => {
  searchKeyword.value = newQuery.search || '';
  selectedCategory.value = newQuery.category || '';
  selectedRoutine.value = newQuery.routine_step || '';
  selectedSkinType.value = newQuery.skin_type || '';
  sortOption.value = newQuery.sort || 'newest';
  loadFilteredProducts();
});

onMounted(() => {
  categoryStore.fetchCategoriesAndBrands();
  loadFilteredProducts();
});
</script>
