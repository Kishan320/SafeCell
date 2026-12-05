<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
      <div>
        <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] leading-tight">
          Product Formulations
        </h1>
        <p class="text-sm text-[#726161] mt-1">Manage formulas, stock units, pricing and active visibility.</p>
      </div>

      <div class="flex flex-wrap items-center gap-2.5 shrink-0">
        <button
          type="button"
          @click="openCreateModal"
          class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-medium bg-[#292323] text-white hover:bg-[#3F3636] transition-colors cursor-pointer"
        >
          <Plus class="w-4 h-4" />
          Add New Formulation
        </button>
      </div>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white p-4 rounded-xl border border-[#F0E4E2] flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center justify-between gap-3">
      <div class="flex items-center gap-2.5 flex-1 min-w-[240px]">
        <div class="relative flex-1">
          <Search class="w-4 h-4 text-[#8B7B7B] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
          <input
            v-model="search"
            @keyup.enter="loadProducts"
            placeholder="Search by name or SKU..."
            class="w-full pl-9 pr-3 py-2 text-sm rounded-lg border border-[#E6D6D3] bg-[#FFFDFC] text-[#292323] placeholder:text-[#9A8989] focus:outline-none focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 transition"
          />
        </div>
        <button
          type="button"
          @click="loadProducts"
          class="px-4 py-2 rounded-lg text-sm font-medium bg-[#C77D87] text-white hover:bg-[#B26772] transition-colors cursor-pointer"
        >
          Search
        </button>
      </div>

      <div class="flex items-center gap-2">
        <label class="text-xs font-medium text-[#726161] whitespace-nowrap">Category</label>
        <select
          v-model="categoryFilter"
          @change="loadProducts"
          class="px-3 py-2 text-sm rounded-lg border border-[#E6D6D3] bg-white text-[#292323] focus:outline-none focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 transition cursor-pointer"
        >
          <option value="">All Categories</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">
            {{ cat.name }}
          </option>
        </select>
      </div>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-xl border border-[#F0E4E2] overflow-hidden">
      <div v-if="loading" class="p-4 space-y-4">
        <div class="skeleton-wave h-10 rounded-lg bg-[#F5E8E6]"></div>
        <div class="divide-y divide-[#F6ECEA]">
          <div v-for="n in 6" :key="n" class="flex items-center gap-4 py-3">
            <div class="skeleton-wave h-12 w-12 rounded-lg bg-[#F5E8E6] shrink-0"></div>
            <div class="flex-1 space-y-2">
              <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-48"></div>
              <div class="skeleton-wave h-2 rounded bg-[#F5E8E6] w-28"></div>
            </div>
            <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-24 hidden md:block"></div>
            <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-16 hidden md:block"></div>
            <div class="skeleton-wave h-5 w-20 rounded-full bg-[#F5E8E6]"></div>
            <div class="skeleton-wave h-5 w-16 rounded-full bg-[#F5E8E6]"></div>
          </div>
        </div>
      </div>

      <div v-else-if="products.length === 0" class="p-6">
        <div class="flex flex-col items-center justify-center text-center py-14 px-6 rounded-xl border border-dashed border-[#E6D6D3] bg-white">
          <div class="w-12 h-12 rounded-full bg-[#F9F2F0] flex items-center justify-center text-[#C77D87] mb-4">
            <PackageOpen class="w-6 h-6" />
          </div>
          <h3 class="font-serif text-2xl font-semibold text-[#292323]">No products found</h3>
          <p class="text-sm text-[#726161] max-w-md mt-2 leading-relaxed">Adjust your search query or category filter to view products.</p>
          <div class="mt-6">
            <button
              type="button"
              @click="openCreateModal"
              class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-medium bg-[#C77D87] text-white hover:bg-[#B26772] transition-colors cursor-pointer"
            >
              <Plus class="w-4 h-4" />
              Add New Formulation
            </button>
          </div>
        </div>
      </div>

      <div v-else class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead>
            <tr class="border-b border-[#F0E4E2] bg-[#FDF9F8]">
              <th class="py-3 px-4 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Formula</th>
              <th class="py-3 px-4 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Category</th>
              <th class="py-3 px-4 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Price</th>
              <th class="py-3 px-4 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Stock</th>
              <th class="py-3 px-4 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Flags</th>
              <th class="py-3 px-4 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Status</th>
              <th class="py-3 px-4 text-[11px] font-medium tracking-wide uppercase text-[#726161] text-right whitespace-nowrap">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#F6ECEA]">
            <tr v-for="prod in products" :key="prod.id" class="hover:bg-[#FDF9F8] transition-colors">
              <!-- Product Info -->
              <td class="py-3.5 px-4">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-lg bg-[#F9F2F0] p-1 flex items-center justify-center border border-[#F0E4E2] shrink-0">
                    <img :src="prod.thumbnail || '/storage/def.png'" class="max-h-full max-w-full object-contain rounded" />
                  </div>
                  <div class="min-w-0">
                    <p class="font-medium text-[#292323] leading-tight">{{ prod.name }}</p>
                    <p class="text-[11px] font-mono text-[#726161] mt-0.5">{{ prod.sku }} • {{ prod.unit }}</p>
                  </div>
                </div>
              </td>

              <!-- Category -->
              <td class="py-3.5 px-4 text-[#292323]">
                {{ prod.category?.name || '—' }}
              </td>

              <!-- Price -->
              <td class="py-3.5 px-4">
                <span class="font-semibold text-[#292323] tabular-nums">₹{{ Number(prod.price).toFixed(2) }}</span>
                <span v-if="prod.discount > 0" class="block text-xs font-medium text-[#26966F] tabular-nums">
                  {{ prod.discount }}% Off
                </span>
              </td>

              <!-- Stock -->
              <td class="py-3.5 px-4">
                <span
                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium tabular-nums"
                  :class="prod.stock <= 10 ? 'bg-[#FCEEEE] text-[#DC5656]' : 'bg-[#F9F2F0] text-[#726161]'"
                >
                  {{ prod.stock }} in stock
                </span>
              </td>

              <!-- Flags -->
              <td class="py-3.5 px-4">
                <div class="flex flex-wrap gap-1">
                  <span v-if="prod.is_featured" class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-[#FBF3E4] text-[#C98722]">Featured</span>
                  <span v-if="prod.is_bestseller" class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-[#EAF6F1] text-[#26966F]">Bestseller</span>
                  <span v-if="prod.is_new_arrival" class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-[#EEF5F8] text-[#4E7D96]">New</span>
                </div>
              </td>

              <!-- Status -->
              <td class="py-3.5 px-4">
                <span
                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium capitalize"
                  :class="prod.status ? 'bg-[#EAF6F1] text-[#26966F]' : 'bg-[#F9F2F0] text-[#726161]'"
                >
                  {{ prod.status ? 'Active' : 'Draft' }}
                </span>
              </td>

              <!-- Actions -->
              <td class="py-3.5 px-4 text-right">
                <div class="inline-flex items-center justify-end gap-1.5">
                  <button
                    type="button"
                    @click="openEditModal(prod)"
                    title="Edit product"
                    class="p-1.5 rounded-lg border border-[#E6D6D3] text-[#292323] hover:border-[#C77D87] hover:text-[#B26772] transition-colors cursor-pointer"
                  >
                    <Pencil class="w-3.5 h-3.5" />
                  </button>
                  <button
                    type="button"
                    @click="deleteProduct(prod.id)"
                    title="Delete product"
                    class="p-1.5 rounded-lg text-[#DC5656] hover:bg-[#FCEEEE] transition-colors cursor-pointer"
                  >
                    <Trash2 class="w-3.5 h-3.5" />
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="!loading && pagination.last_page > 1" class="px-4 py-4 border-t border-[#F0E4E2] flex flex-col sm:flex-row justify-between items-center gap-3">
        <span class="text-xs text-[#726161] tabular-nums">Total {{ pagination.total }} products</span>
        <div class="flex items-center gap-1.5">
          <button
            type="button"
            :disabled="pagination.current_page <= 1"
            @click="loadPage(pagination.current_page - 1)"
            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg border border-[#E6D6D3] bg-white text-[#292323] hover:border-[#C77D87] disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer transition-colors"
          >
            <ChevronLeft class="w-3.5 h-3.5" />
            Prev
          </button>
          <span class="px-2 py-1 text-xs font-medium text-[#292323] tabular-nums">{{ pagination.current_page }} / {{ pagination.last_page }}</span>
          <button
            type="button"
            :disabled="pagination.current_page >= pagination.last_page"
            @click="loadPage(pagination.current_page + 1)"
            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg border border-[#E6D6D3] bg-white text-[#292323] hover:border-[#C77D87] disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer transition-colors"
          >
            Next
            <ChevronRight class="w-3.5 h-3.5" />
          </button>
        </div>
      </div>
    </div>

    <!-- Create / Edit Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 sm:p-6">
      <div @click="showModal = false" class="fixed inset-0 bg-[#292323]/40 backdrop-blur-sm"></div>

      <div class="relative bg-white rounded-2xl max-w-2xl w-full shadow-2xl z-10 border border-[#F0E4E2] max-h-[90vh] flex flex-col overflow-hidden">
        <div class="flex items-start justify-between gap-4 px-6 py-4 border-b border-[#F0E4E2] shrink-0">
          <h3 class="font-serif text-2xl font-semibold text-[#292323] leading-tight">
            {{ editingId ? 'Edit Product Formulation' : 'Create New Product' }}
          </h3>
          <button
            type="button"
            aria-label="Close modal"
            class="p-2 -mr-2 rounded-lg text-[#726161] hover:text-[#292323] hover:bg-[#F9F2F0] transition-colors cursor-pointer"
            @click="showModal = false"
          >
            <X class="w-5 h-5" />
          </button>
        </div>

        <form @submit.prevent="saveProduct" class="px-6 py-5 overflow-y-auto flex-1 space-y-4">
          <!-- Name & SKU -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Product Title *</label>
              <input v-model="form.name" required class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition" />
            </div>
            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">SKU</label>
              <input v-model="form.sku" placeholder="Auto-generated" class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition" />
            </div>
          </div>

          <!-- Category & Brand -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Category</label>
              <select v-model="form.category_id" class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition cursor-pointer">
                <option :value="null">None</option>
                <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Brand</label>
              <select v-model="form.brand_id" class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition cursor-pointer">
                <option :value="null">None</option>
                <option v-for="b in brands" :key="b.id" :value="b.id">{{ b.name }}</option>
              </select>
            </div>
          </div>

          <!-- Price, Discount, Stock & Unit -->
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Price (₹) *</label>
              <input v-model="form.price" type="number" step="0.01" required class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition" />
            </div>
            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Discount (%)</label>
              <input v-model="form.discount" type="number" step="0.01" class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition" />
            </div>
            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Initial Stock</label>
              <input v-model="form.stock" type="number" class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition" />
            </div>
            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Volume/Unit</label>
              <input v-model="form.unit" placeholder="e.g. 30ml, 50g" class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition" />
            </div>
          </div>

          <!-- Skin Type & Routine Step -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Skin Type</label>
              <input v-model="form.skin_type" placeholder="e.g. Dry & Sensitive Skin" class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition" />
            </div>
            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Routine Step</label>
              <select v-model="form.routine_step" class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition cursor-pointer">
                <option value="Cleanse">Cleanse</option>
                <option value="Tone">Tone</option>
                <option value="Treat">Treat</option>
                <option value="Moisturize">Moisturize</option>
                <option value="Protect">Protect</option>
                <option value="Body Care">Body Care</option>
                <option value="Routine Kit">Routine Kit</option>
              </select>
            </div>
          </div>

          <!-- Image Upload & URL -->
          <div>
            <ImageUploader
              v-model="form.thumbnail"
              type="product"
              label="Product Thumbnail Image"
            />
          </div>

          <!-- Short Description -->
          <div>
            <label class="block text-xs font-medium text-[#726161] mb-1.5">Short Summary</label>
            <textarea v-model="form.short_description" rows="2" class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"></textarea>
          </div>

          <!-- Ingredients -->
          <div>
            <label class="block text-xs font-medium text-[#726161] mb-1.5">Key Ingredients & Actives</label>
            <textarea v-model="form.ingredients" rows="2" class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"></textarea>
          </div>

          <!-- Flags & Status -->
          <div class="flex flex-wrap gap-4 pt-2">
            <label class="flex items-center gap-2 cursor-pointer text-sm text-[#292323]">
              <input type="checkbox" v-model="form.is_featured" class="accent-[#C77D87]" />
              <span class="font-medium">Featured Formula</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer text-sm text-[#292323]">
              <input type="checkbox" v-model="form.is_bestseller" class="accent-[#C77D87]" />
              <span class="font-medium">Best Seller</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer text-sm text-[#292323]">
              <input type="checkbox" v-model="form.is_new_arrival" class="accent-[#C77D87]" />
              <span class="font-medium">New Arrival</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer text-sm text-[#292323]">
              <input type="checkbox" v-model="form.status" class="accent-[#C77D87]" />
              <span class="font-medium">Active Visibility</span>
            </label>
          </div>

          <!-- Actions -->
          <div class="pt-4 border-t border-[#F0E4E2] flex flex-col sm:flex-row justify-end gap-2.5">
            <button
              type="button"
              @click="showModal = false"
              class="px-5 py-2.5 rounded-lg text-sm font-medium bg-white text-[#292323] border border-[#E4D3CF] hover:border-[#C77D87] hover:text-[#B26772] transition-colors cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="px-5 py-2.5 rounded-lg text-sm font-medium bg-[#292323] text-white hover:bg-[#3F3636] transition-colors cursor-pointer"
            >
              Save Product Formulation
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import adminService from '@/services/adminService';
import ImageUploader from '@/components/common/ImageUploader.vue';
import { useToastStore } from '@/stores/toastStore';
import { ChevronLeft, ChevronRight, PackageOpen, Pencil, Plus, Search, Trash2, X } from 'lucide-vue-next';

const toast = useToastStore();
const products = ref([]);
const categories = ref([]);
const brands = ref([]);
const pagination = ref({});
const loading = ref(true);

const search = ref('');
const categoryFilter = ref('');

const showModal = ref(false);
const editingId = ref(null);

const form = ref({
  name: '',
  sku: '',
  category_id: null,
  brand_id: null,
  price: 999,
  discount_type: 'percent',
  discount: 0,
  stock: 50,
  unit: '30ml',
  skin_type: 'All Skin Types',
  routine_step: 'Treat',
  thumbnail: '',
  short_description: '',
  ingredients: '',
  is_featured: false,
  is_bestseller: false,
  is_new_arrival: false,
  status: true,
});

const loadProducts = async (page = 1) => {
  loading.value = true;
  try {
    const res = await adminService.getProducts({
      search: search.value,
      category_id: categoryFilter.value,
      page,
    });
    if (res.success && res.data) {
      products.value = res.data.data;
      pagination.value = {
        current_page: res.data.current_page,
        last_page: res.data.last_page,
        total: res.data.total,
      };
    }
  } catch (err) {
    console.error(err);
  } finally {
    loading.value = false;
  }
};

const loadPage = (page) => {
  loadProducts(page);
};

const openCreateModal = () => {
  editingId.value = null;
  form.value = {
    name: '',
    sku: '',
    category_id: categories.value[0]?.id || null,
    brand_id: brands.value[0]?.id || null,
    price: 999,
    discount_type: 'percent',
    discount: 0,
    stock: 50,
    unit: '30ml',
    skin_type: 'All Skin Types',
    routine_step: 'Treat',
    thumbnail: '/storage/product/serum-prod-1.png',
    short_description: '',
    ingredients: '',
    is_featured: false,
    is_bestseller: false,
    is_new_arrival: false,
    status: true,
  };
  showModal.value = true;
};

const openEditModal = (prod) => {
  editingId.value = prod.id;
  form.value = {
    name: prod.name,
    sku: prod.sku,
    category_id: prod.category_id,
    brand_id: prod.brand_id,
    price: prod.price,
    discount_type: prod.discount_type || 'percent',
    discount: prod.discount || 0,
    stock: prod.stock,
    unit: prod.unit,
    skin_type: prod.skin_type,
    routine_step: prod.routine_step || 'Treat',
    thumbnail: prod.thumbnail,
    short_description: prod.short_description,
    ingredients: prod.ingredients,
    is_featured: Boolean(prod.is_featured),
    is_bestseller: Boolean(prod.is_bestseller),
    is_new_arrival: Boolean(prod.is_new_arrival),
    status: Boolean(prod.status),
  };
  showModal.value = true;
};

const saveProduct = async () => {
  try {
    if (editingId.value) {
      await adminService.updateProduct(editingId.value, form.value);
      toast.success('Product updated successfully!');
    } else {
      await adminService.createProduct(form.value);
      toast.success('Product created successfully!');
    }
    showModal.value = false;
    loadProducts(pagination.value.current_page || 1);
  } catch (err) {
    toast.error(err.response?.data?.message || 'Error saving product.');
  }
};

const deleteProduct = async (id) => {
  if (!confirm('Are you sure you want to delete this formulation?')) return;
  try {
    await adminService.deleteProduct(id);
    toast.info('Product formulation deleted.');
    loadProducts(pagination.value.current_page || 1);
  } catch (err) {
    toast.error('Failed to delete product.');
  }
};

onMounted(async () => {
  loadProducts();
  try {
    const [cRes, bRes] = await Promise.all([
      adminService.getCategories(),
      adminService.getBrands(),
    ]);
    if (cRes.success) categories.value = cRes.data;
    if (bRes.success) brands.value = bRes.data;
  } catch (err) {}
});
</script>
