<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    <!-- Header Banner -->
    <div class="pb-8 mb-8 border-b border-[#F0E4E2]">
      <div class="flex items-center gap-2 text-xs text-[#726161] mb-3 font-medium">
        <router-link to="/" class="hover:text-[#292323]">Home</router-link>
        <span>/</span>
        <span class="text-[#292323] font-semibold">Shop Formulations</span>
      </div>
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
          <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323]">
            {{ pageTitle }}
          </h1>
          <p class="text-sm text-[#726161] mt-1 max-w-2xl">
            Explore our complete library of cellular barrier repair serums, mineral sunscreens, and dermatological essentials.
          </p>
        </div>
        <p class="text-xs font-medium text-[#726161] tabular-nums shrink-0">
          Showing {{ productStore.products.length }} of {{ productStore.pagination.total }} products
        </p>
      </div>
    </div>

    <!-- Quick Category Pills & Sort -->
    <div class="rounded-xl bg-white border border-[#F0E4E2] p-3.5 mb-6 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
      <!-- Quick Category Pills -->
      <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0 max-w-full">
        <button
          @click="selectCategory('')"
          class="px-4 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition-colors cursor-pointer"
          :class="!selectedCategory ? 'bg-[#292323] text-white' : 'bg-[#F9F2F0] text-[#5C4E4E] hover:bg-[#F5E8E6]'"
        >
          All ({{ productStore.pagination.total }})
        </button>
        <button
          v-for="cat in categoryStore.categories"
          :key="cat.id"
          @click="selectCategory(cat.slug)"
          class="px-4 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition-colors cursor-pointer"
          :class="selectedCategory === cat.slug ? 'bg-[#292323] text-white' : 'bg-[#F9F2F0] text-[#5C4E4E] hover:bg-[#F5E8E6]'"
        >
          {{ cat.name }}
        </button>
      </div>

      <!-- Sort Dropdown & Mobile Filters -->
      <div class="flex items-center gap-2 shrink-0 sm:ml-auto">
        <button
          type="button"
          class="lg:hidden inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-[#E4D3CF] bg-white text-xs font-medium text-[#292323] cursor-pointer hover:border-[#C77D87]"
          @click="mobileFiltersOpen = true"
        >
          <SlidersHorizontal class="w-4 h-4" />
          Filters
        </button>

        <label class="hidden sm:block text-xs text-[#726161] font-medium">Sort By:</label>
        <select
          v-model="sortOption"
          @change="handleSortChange"
          aria-label="Sort products"
          class="rounded-lg border border-[#E4D3CF] bg-white px-3 py-2 text-xs font-medium text-[#292323] focus:outline-none focus:border-[#C77D87] cursor-pointer"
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
      <span class="text-[#726161] font-semibold">Active Filters:</span>
      <span v-if="searchKeyword" class="px-2.5 py-0.5 rounded-full bg-[#FDF5F3] text-[#AD626D] font-medium inline-flex items-center gap-1">
        <span>Search: "{{ searchKeyword }}"</span>
        <button @click="clearSearch" class="hover:font-bold cursor-pointer">✕</button>
      </span>
      <span v-if="selectedCategory" class="px-2.5 py-0.5 rounded-full bg-[#FDF5F3] text-[#AD626D] font-medium inline-flex items-center gap-1">
        <span>Category: {{ selectedCategory }}</span>
        <button @click="selectCategory('')" class="hover:font-bold cursor-pointer">✕</button>
      </span>
      <span v-if="selectedRoutine" class="px-2.5 py-0.5 rounded-full bg-[#FDF5F3] text-[#AD626D] font-medium inline-flex items-center gap-1">
        <span>Step: {{ selectedRoutine }}</span>
        <button @click="selectRoutine('')" class="hover:font-bold cursor-pointer">✕</button>
      </span>
      <button @click="clearAllFilters" class="text-[#726161] hover:text-[#292323] underline text-xs font-medium ml-2 cursor-pointer">
        Clear All
      </button>
    </div>

    <!-- Main Content Layout (Sidebar + Products Grid) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

      <!-- Desktop Sidebar Filters -->
      <aside class="hidden lg:block lg:col-span-3 lg:sticky lg:top-24 rounded-xl bg-white border border-[#F0E4E2] p-5 space-y-6">
        <!-- Search within Catalog -->
        <div>
          <h4 class="text-xs font-semibold text-[#292323] mb-2">Search</h4>
          <div class="flex items-center border border-[#E4D3CF] rounded-lg px-3 py-2 bg-[#FFFDFC] focus-within:border-[#C77D87] transition">
            <input
              v-model="searchKeyword"
              @keyup.enter="applyFilters"
              placeholder="e.g. Niacinamide, SPF"
              class="w-full bg-transparent text-xs outline-none text-[#292323] placeholder-[#9A8989]"
            />
            <button @click="applyFilters" class="text-[#726161] hover:text-[#C77D87] cursor-pointer" aria-label="Apply search">
              <Search class="w-4 h-4" />
            </button>
          </div>
        </div>

        <!-- Routine Step -->
        <div class="border-t border-[#F0E4E2] pt-5">
          <h4 class="text-xs font-semibold text-[#292323] mb-2.5">Routine Step</h4>
          <div class="space-y-1.5 text-xs">
            <label
              v-for="step in ['Cleanse', 'Tone', 'Treat', 'Moisturize', 'Protect', 'Body Care']"
              :key="step"
              class="flex items-center gap-2 cursor-pointer text-[#5C4E4E] hover:text-[#292323]"
            >
              <input
                type="radio"
                name="routine"
                :value="step"
                v-model="selectedRoutine"
                @change="applyFilters"
                class="accent-[#C77D87]"
              />
              <span>{{ step }}</span>
            </label>
          </div>
        </div>

        <!-- Skin Type Target -->
        <div class="border-t border-[#F0E4E2] pt-5">
          <h4 class="text-xs font-semibold text-[#292323] mb-2.5">Skin Type Target</h4>
          <div class="space-y-1.5 text-xs">
            <label
              v-for="type in ['All Skin Types', 'Sensitive', 'Dry', 'Oily', 'Combination']"
              :key="type"
              class="flex items-center gap-2 cursor-pointer text-[#5C4E4E] hover:text-[#292323]"
            >
              <input
                type="radio"
                name="skin_type"
                :value="type"
                v-model="selectedSkinType"
                @change="applyFilters"
                class="accent-[#C77D87]"
              />
              <span>{{ type }}</span>
            </label>
          </div>
        </div>

        <!-- Reset Button -->
        <button
          @click="clearAllFilters"
          class="w-full py-2.5 rounded-lg border border-[#E4D3CF] bg-white text-[#292323] text-xs font-medium hover:border-[#C77D87] hover:text-[#B26772] transition-colors cursor-pointer"
        >
          Reset All Filters
        </button>
      </aside>

      <!-- Products Grid -->
      <div class="lg:col-span-9">
        <!-- Loading State -->
        <div v-if="productStore.loading" class="text-center py-20">
          <div class="w-10 h-10 border-2 border-[#F0E4E2] border-t-[#C77D87] rounded-full animate-spin mx-auto mb-3"></div>
          <p class="text-xs text-[#726161] font-medium">Retrieving formulas from SafeCell database...</p>
        </div>

        <!-- Empty State -->
        <div v-else-if="productStore.products.length === 0" class="text-center py-14 rounded-xl border border-dashed border-[#E6D6D3] bg-white px-6">
          <div class="w-12 h-12 rounded-full bg-[#F9F2F0] text-[#C77D87] flex items-center justify-center mx-auto mb-4">
            <SearchX class="w-5 h-5" />
          </div>
          <h3 class="font-serif text-xl font-semibold text-[#292323]">No formulations found</h3>
          <p class="text-xs text-[#726161] mt-1 max-w-sm mx-auto">
            Try adjusting your search criteria or resetting filters to see our full skincare catalog.
          </p>
          <button
            @click="clearAllFilters"
            class="mt-5 px-6 py-2.5 rounded-lg bg-[#C77D87] text-white text-xs font-medium hover:bg-[#B26772] transition-colors cursor-pointer"
          >
            Clear Filters
          </button>
        </div>

        <!-- Product Grid -->
        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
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
          class="mt-12 flex justify-center items-center gap-2"
        >
          <button
            :disabled="productStore.pagination.currentPage <= 1"
            @click="goToPage(productStore.pagination.currentPage - 1)"
            class="px-3 py-1.5 rounded-lg border border-[#E4D3CF] bg-white text-xs font-medium text-[#292323] hover:border-[#C77D87] transition-colors disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
          >
            Previous
          </button>

          <button
            v-for="p in productStore.pagination.lastPage"
            :key="p"
            @click="goToPage(p)"
            class="w-8 h-8 rounded-lg text-xs font-medium transition-colors cursor-pointer"
            :class="p === productStore.pagination.currentPage ? 'bg-[#292323] text-white' : 'border border-[#E4D3CF] bg-white text-[#292323] hover:border-[#C77D87]'"
          >
            {{ p }}
          </button>

          <button
            :disabled="productStore.pagination.currentPage >= productStore.pagination.lastPage"
            @click="goToPage(productStore.pagination.currentPage + 1)"
            class="px-3 py-1.5 rounded-lg border border-[#E4D3CF] bg-white text-xs font-medium text-[#292323] hover:border-[#C77D87] transition-colors disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
          >
            Next
          </button>
        </div>
      </div>
    </div>

    <!-- Mobile Filter Drawer -->
    <div v-if="mobileFiltersOpen" class="fixed inset-0 z-50 lg:hidden flex">
      <div class="fixed inset-0 bg-[#292323]/40 backdrop-blur-sm" @click="mobileFiltersOpen = false" />
      <div class="relative z-10 ml-auto w-80 max-w-[85vw] bg-[#FFF9F7] h-full overflow-y-auto p-4">
        <div class="flex items-center justify-between mb-4">
          <span class="font-serif text-xl font-semibold text-[#292323]">Refine Selection</span>
          <button type="button" class="p-1.5 text-[#726161] hover:text-[#292323] cursor-pointer" @click="mobileFiltersOpen = false">
            <X class="w-5 h-5" />
          </button>
        </div>

        <!-- Search within Catalog -->
        <div class="mb-5">
          <h4 class="text-xs font-semibold text-[#292323] mb-2">Search</h4>
          <div class="flex items-center border border-[#E4D3CF] rounded-lg px-3 py-2 bg-white focus-within:border-[#C77D87] transition">
            <input
              v-model="searchKeyword"
              @keyup.enter="applyFilters"
              placeholder="e.g. Niacinamide, SPF"
              class="w-full bg-transparent text-xs outline-none text-[#292323] placeholder-[#9A8989]"
            />
            <button @click="applyFilters" class="text-[#726161] hover:text-[#C77D87] cursor-pointer" aria-label="Apply search">
              <Search class="w-4 h-4" />
            </button>
          </div>
        </div>

        <!-- Quick Category Pills -->
        <div class="mb-5">
          <h4 class="text-xs font-semibold text-[#292323] mb-2.5">Category</h4>
          <div class="flex flex-wrap gap-2">
            <button
              @click="selectCategory('')"
              class="px-3 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition-colors cursor-pointer"
              :class="!selectedCategory ? 'bg-[#292323] text-white' : 'bg-white border border-[#E4D3CF] text-[#5C4E4E] hover:border-[#C77D87]'"
            >
              All ({{ productStore.pagination.total }})
            </button>
            <button
              v-for="cat in categoryStore.categories"
              :key="cat.id"
              @click="selectCategory(cat.slug)"
              class="px-3 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition-colors cursor-pointer"
              :class="selectedCategory === cat.slug ? 'bg-[#292323] text-white' : 'bg-white border border-[#E4D3CF] text-[#5C4E4E] hover:border-[#C77D87]'"
            >
              {{ cat.name }}
            </button>
          </div>
        </div>

        <!-- Routine Step -->
        <div class="border-t border-[#F0E4E2] pt-4 mb-5">
          <h4 class="text-xs font-semibold text-[#292323] mb-2.5">Routine Step</h4>
          <div class="space-y-1.5 text-xs">
            <label
              v-for="step in ['Cleanse', 'Tone', 'Treat', 'Moisturize', 'Protect', 'Body Care']"
              :key="'m-' + step"
              class="flex items-center gap-2 cursor-pointer text-[#5C4E4E] hover:text-[#292323]"
            >
              <input
                type="radio"
                name="routine-mobile"
                :value="step"
                v-model="selectedRoutine"
                @change="applyFilters"
                class="accent-[#C77D87]"
              />
              <span>{{ step }}</span>
            </label>
          </div>
        </div>

        <!-- Skin Type Target -->
        <div class="border-t border-[#F0E4E2] pt-4 mb-5">
          <h4 class="text-xs font-semibold text-[#292323] mb-2.5">Skin Type Target</h4>
          <div class="space-y-1.5 text-xs">
            <label
              v-for="type in ['All Skin Types', 'Sensitive', 'Dry', 'Oily', 'Combination']"
              :key="'m-' + type"
              class="flex items-center gap-2 cursor-pointer text-[#5C4E4E] hover:text-[#292323]"
            >
              <input
                type="radio"
                name="skin_type-mobile"
                :value="type"
                v-model="selectedSkinType"
                @change="applyFilters"
                class="accent-[#C77D87]"
              />
              <span>{{ type }}</span>
            </label>
          </div>
        </div>

        <!-- Reset Button -->
        <button
          @click="clearAllFilters"
          class="w-full py-2.5 rounded-lg border border-[#E4D3CF] bg-white text-[#292323] text-xs font-medium hover:border-[#C77D87] hover:text-[#B26772] transition-colors cursor-pointer"
        >
          Reset All Filters
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { Search, SearchX, SlidersHorizontal, X } from 'lucide-vue-next';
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
const mobileFiltersOpen = ref(false);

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
