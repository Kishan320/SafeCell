<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
      <div>
        <h1 class="text-2xl font-bold text-foreground">
          Product Formulations
        </h1>
        <p class="text-xs text-muted-foreground mt-0.5">Manage formulas, stock units, pricing and active visibility.</p>
      </div>

      <button
        @click="openCreateModal"
        class="px-5 py-2.5 rounded-lg bg-primary text-primary-foreground font-bold text-xs hover:bg-primary/90 transition shadow-sm flex items-center space-x-2"
      >
        <span>+</span>
        <span>Add New Formulation</span>
      </button>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-card p-4 rounded-xl border border-border flex flex-wrap items-center justify-between gap-4 text-xs">
      <div class="flex items-center space-x-3 flex-1 min-w-[240px]">
        <input
          v-model="search"
          @keyup.enter="loadProducts"
          placeholder="Search by name or SKU..."
          class="w-full p-2 bg-card border border-border rounded-lg outline-none text-xs text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/30"
        />
        <button
          @click="loadProducts"
          class="px-4 py-2 bg-primary text-primary-foreground rounded-lg font-bold hover:bg-primary/90"
        >
          Search
        </button>
      </div>

      <div class="flex items-center space-x-2">
        <label class="text-muted-foreground font-semibold">Category:</label>
        <select
          v-model="categoryFilter"
          @change="loadProducts"
          class="p-2 bg-card border border-border rounded-lg outline-none font-semibold text-xs text-foreground focus:ring-2 focus:ring-primary/30"
        >
          <option value="">All Categories</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">
            {{ cat.name }}
          </option>
        </select>
      </div>
    </div>

    <!-- Products Table -->
    <div class="bg-card rounded-xl border border-border shadow-sm overflow-hidden">
      <div v-if="loading" class="text-center py-20 text-xs text-muted-foreground">
        Loading product formulations...
      </div>

      <table v-else class="w-full text-left text-xs">
        <thead class="bg-muted text-muted-foreground border-b border-border uppercase tracking-wider text-[10px]">
          <tr>
            <th class="py-3 px-4">Formula</th>
            <th class="py-3 px-4">Category</th>
            <th class="py-3 px-4">Price</th>
            <th class="py-3 px-4">Stock</th>
            <th class="py-3 px-4">Flags</th>
            <th class="py-3 px-4">Status</th>
            <th class="py-3 px-4 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-border">
          <tr v-for="prod in products" :key="prod.id" class="hover:bg-muted transition">
            <!-- Product Info -->
            <td class="py-3 px-4">
              <div class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-lg bg-muted p-1 flex items-center justify-center border border-border flex-shrink-0">
                  <img :src="prod.thumbnail || '/storage/def.png'" class="max-h-full max-w-full object-contain" />
                </div>
                <div>
                  <p class="font-bold text-foreground text-sm leading-tight">{{ prod.name }}</p>
                  <p class="font-mono text-[11px] text-muted-foreground mt-0.5">{{ prod.sku }} • {{ prod.unit }}</p>
                </div>
              </div>
            </td>

            <!-- Category -->
            <td class="py-3 px-4 text-foreground font-medium">
              {{ prod.category?.name || '—' }}
            </td>

            <!-- Price -->
            <td class="py-3 px-4">
              <span class="font-bold text-foreground">₹{{ Number(prod.price).toFixed(2) }}</span>
              <span v-if="prod.discount > 0" class="block text-[10px] text-positive font-bold">
                {{ prod.discount }}% Off
              </span>
            </td>

            <!-- Stock -->
            <td class="py-3 px-4">
              <span
                class="font-bold px-2 py-0.5 rounded-full text-[10px]"
                :class="prod.stock <= 10 ? 'bg-danger-bg text-danger' : 'bg-muted text-foreground'"
              >
                {{ prod.stock }} in stock
              </span>
            </td>

            <!-- Flags -->
            <td class="py-3 px-4">
              <div class="flex flex-wrap gap-1 text-[9px] font-bold">
                <span v-if="prod.is_featured" class="bg-warning-bg text-warning px-1.5 py-0.5 rounded">Featured</span>
                <span v-if="prod.is_bestseller" class="bg-positive-bg text-positive px-1.5 py-0.5 rounded">Bestseller</span>
                <span v-if="prod.is_new_arrival" class="bg-info-bg text-info px-1.5 py-0.5 rounded">New</span>
              </div>
            </td>

            <!-- Status -->
            <td class="py-3 px-4">
              <span
                class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                :class="prod.status ? 'bg-positive-bg text-positive' : 'bg-muted text-muted-foreground'"
              >
                {{ prod.status ? 'Active' : 'Draft' }}
              </span>
            </td>

            <!-- Actions -->
            <td class="py-3 px-4 text-right space-x-2">
              <button
                @click="openEditModal(prod)"
                class="text-foreground hover:text-foreground font-bold underline"
              >
                Edit
              </button>
              <button
                @click="deleteProduct(prod.id)"
                class="text-danger hover:text-danger font-bold underline"
              >
                Delete
              </button>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Pagination -->
      <div v-if="pagination.last_page > 1" class="p-4 border-t border-border flex justify-between items-center text-xs">
        <span class="text-muted-foreground">Total {{ pagination.total }} products</span>
        <div class="flex space-x-2">
          <button
            :disabled="pagination.current_page <= 1"
            @click="loadPage(pagination.current_page - 1)"
            class="px-3 py-1 rounded-lg border border-border hover:bg-muted disabled:opacity-30"
          >
            Prev
          </button>
          <span class="px-2 py-1 font-bold">{{ pagination.current_page }} / {{ pagination.last_page }}</span>
          <button
            :disabled="pagination.current_page >= pagination.last_page"
            @click="loadPage(pagination.current_page + 1)"
            class="px-3 py-1 rounded-lg border border-border hover:bg-muted disabled:opacity-30"
          >
            Next
          </button>
        </div>
      </div>
    </div>

    <!-- Create / Edit Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4">
      <div @click="showModal = false" class="fixed inset-0 bg-black/40 backdrop-blur-sm"></div>
      
      <div class="relative bg-card rounded-xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl z-10 border border-border max-h-[90vh] overflow-y-auto">
        <h3 class="text-xl font-bold text-foreground mb-6">
          {{ editingId ? 'Edit Product Formulation' : 'Create New Product' }}
        </h3>

        <form @submit.prevent="saveProduct" class="space-y-4 text-xs">
          <!-- Name & SKU -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="sm:col-span-2">
              <label class="block font-bold text-foreground mb-1">Product Title *</label>
              <input v-model="form.name" required class="w-full p-2.5 bg-card border border-border rounded-lg outline-none text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/30" />
            </div>
            <div>
              <label class="block font-bold text-foreground mb-1">SKU</label>
              <input v-model="form.sku" placeholder="Auto-generated" class="w-full p-2.5 bg-card border border-border rounded-lg outline-none text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/30" />
            </div>
          </div>

          <!-- Category & Brand -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block font-bold text-foreground mb-1">Category</label>
              <select v-model="form.category_id" class="w-full p-2.5 bg-card border border-border rounded-lg outline-none text-foreground focus:ring-2 focus:ring-primary/30">
                <option :value="null">None</option>
                <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
              </select>
            </div>
            <div>
              <label class="block font-bold text-foreground mb-1">Brand</label>
              <select v-model="form.brand_id" class="w-full p-2.5 bg-card border border-border rounded-lg outline-none text-foreground focus:ring-2 focus:ring-primary/30">
                <option :value="null">None</option>
                <option v-for="b in brands" :key="b.id" :value="b.id">{{ b.name }}</option>
              </select>
            </div>
          </div>

          <!-- Price, Discount, Stock & Unit -->
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div>
              <label class="block font-bold text-foreground mb-1">Price (₹) *</label>
              <input v-model="form.price" type="number" step="0.01" required class="w-full p-2.5 bg-card border border-border rounded-lg outline-none text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/30" />
            </div>
            <div>
              <label class="block font-bold text-foreground mb-1">Discount (%)</label>
              <input v-model="form.discount" type="number" step="0.01" class="w-full p-2.5 bg-card border border-border rounded-lg outline-none text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/30" />
            </div>
            <div>
              <label class="block font-bold text-foreground mb-1">Initial Stock</label>
              <input v-model="form.stock" type="number" class="w-full p-2.5 bg-card border border-border rounded-lg outline-none text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/30" />
            </div>
            <div>
              <label class="block font-bold text-foreground mb-1">Volume/Unit</label>
              <input v-model="form.unit" placeholder="e.g. 30ml, 50g" class="w-full p-2.5 bg-card border border-border rounded-lg outline-none text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/30" />
            </div>
          </div>

          <!-- Skin Type & Routine Step -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block font-bold text-foreground mb-1">Skin Type</label>
              <input v-model="form.skin_type" placeholder="e.g. Dry & Sensitive Skin" class="w-full p-2.5 bg-card border border-border rounded-lg outline-none text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/30" />
            </div>
            <div>
              <label class="block font-bold text-foreground mb-1">Routine Step</label>
              <select v-model="form.routine_step" class="w-full p-2.5 bg-card border border-border rounded-lg outline-none text-foreground focus:ring-2 focus:ring-primary/30">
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
            <label class="block font-bold text-foreground mb-1">Product Thumbnail Image</label>
            <div class="flex items-center space-x-3">
              <input v-model="form.thumbnail" placeholder="/storage/product/serum-prod-1.png" class="flex-1 p-2.5 bg-card border border-border rounded-lg outline-none text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/30" />
              <label class="px-4 py-2.5 bg-card border border-border text-foreground hover:bg-muted rounded-lg font-bold cursor-pointer transition">
                <span>Upload</span>
                <input type="file" @change="uploadImage" class="hidden" accept="image/*" />
              </label>
            </div>
            <p v-if="uploadingImage" class="text-xs text-warning mt-1 font-bold">Uploading file...</p>
          </div>

          <!-- Short Description -->
          <div>
            <label class="block font-bold text-foreground mb-1">Short Summary</label>
            <textarea v-model="form.short_description" rows="2" class="w-full p-2.5 bg-card border border-border rounded-lg outline-none text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/30"></textarea>
          </div>

          <!-- Ingredients -->
          <div>
            <label class="block font-bold text-foreground mb-1">Key Ingredients & Actives</label>
            <textarea v-model="form.ingredients" rows="2" class="w-full p-2.5 bg-card border border-border rounded-lg outline-none text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/30"></textarea>
          </div>

          <!-- Flags & Status -->
          <div class="flex flex-wrap gap-4 pt-2">
            <label class="flex items-center space-x-2 cursor-pointer">
              <input type="checkbox" v-model="form.is_featured" class="accent-primary" />
              <span class="font-bold">Featured Formula</span>
            </label>
            <label class="flex items-center space-x-2 cursor-pointer">
              <input type="checkbox" v-model="form.is_bestseller" class="accent-primary" />
              <span class="font-bold">Best Seller</span>
            </label>
            <label class="flex items-center space-x-2 cursor-pointer">
              <input type="checkbox" v-model="form.is_new_arrival" class="accent-primary" />
              <span class="font-bold">New Arrival</span>
            </label>
            <label class="flex items-center space-x-2 cursor-pointer">
              <input type="checkbox" v-model="form.status" class="accent-primary" />
              <span class="font-bold">Active Visibility</span>
            </label>
          </div>

          <!-- Actions -->
          <div class="pt-4 border-t border-border flex space-x-3">
            <button
              type="button"
              @click="showModal = false"
              class="flex-1 py-3 border border-border rounded-lg font-bold text-foreground hover:bg-muted"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="flex-1 py-3 bg-primary text-primary-foreground rounded-lg font-bold hover:bg-primary/90 transition shadow-md"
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
import { useToastStore } from '@/stores/toastStore';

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
const uploadingImage = ref(false);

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

const uploadImage = async (e) => {
  const file = e.target.files[0];
  if (!file) return;
  uploadingImage.value = true;
  const formData = new FormData();
  formData.append('image', file);
  try {
    const res = await adminService.uploadProductImage(formData);
    if (res.success && res.data?.url) {
      form.value.thumbnail = res.data.url;
      toast.success('Image uploaded successfully!');
    }
  } catch (err) {
    toast.error('Failed to upload image.');
  } finally {
    uploadingImage.value = false;
  }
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
