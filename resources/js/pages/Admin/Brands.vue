<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Brands</h1>
                <p class="text-sm text-muted-foreground">Manage partner skincare and cosmetics brands</p>
            </div>
            <button
                @click="openModal()"
                class="inline-flex items-center justify-center space-x-2 px-5 py-2.5 bg-primary hover:bg-primary/90 text-primary-foreground rounded-lg text-sm font-medium transition-colors shadow-sm"
            >
                <Plus class="w-4 h-4" />
                <span>Add Brand</span>
            </button>
        </div>

        <!-- Brands Grid -->
        <div v-if="loading" class="p-12 text-center bg-card rounded-xl border border-border">
            <Loader2 class="w-8 h-8 animate-spin text-primary mx-auto mb-2" />
            <p class="text-sm text-muted-foreground">Loading brands...</p>
        </div>

        <div v-else-if="brands.length === 0" class="p-12 text-center bg-card rounded-xl border border-border text-muted-foreground">
            No brands found. Click "Add Brand" to create one.
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div
                v-for="brand in brands"
                :key="brand.id"
                class="card-hover bg-card p-6 rounded-xl border border-border shadow-sm flex flex-col justify-between hover:border-border transition-colors"
            >
                <div>
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-14 h-14 rounded-lg bg-muted border border-border p-2 flex items-center justify-center overflow-hidden">
                            <img v-if="brand.logo" :src="brand.logo" :alt="brand.name" class="max-w-full max-h-full object-contain" />
                            <span v-else class="font-bold text-lg text-foreground">{{ brand.name.charAt(0) }}</span>
                        </div>
                        <span :class="brand.status ? 'bg-positive-bg text-positive' : 'bg-danger-bg text-danger'" class="px-2.5 py-0.5 rounded-full text-xs font-semibold">
                            {{ brand.status ? 'Active' : 'Inactive' }}
                        </span>
                    </div>

                    <h3 class="font-bold text-lg text-foreground">{{ brand.name }}</h3>
                    <p class="text-xs text-muted-foreground font-mono mt-0.5 mb-2">/{{ brand.slug }}</p>
                    <p class="text-xs text-foreground line-clamp-2 mb-4">{{ brand.description || 'No description provided.' }}</p>
                </div>

                <div class="pt-4 border-t border-border flex items-center justify-between text-xs text-muted-foreground">
                    <span>{{ brand.products_count ?? 0 }} Products</span>
                    <div class="flex items-center space-x-2">
                        <button
                            @click="openModal(brand)"
                            class="p-1.5 hover:bg-muted text-muted-foreground hover:text-foreground rounded transition-colors"
                            title="Edit"
                        >
                            <Edit2 class="w-4 h-4" />
                        </button>
                        <button
                            @click="deleteBrand(brand.id)"
                            class="p-1.5 hover:bg-danger-bg text-muted-foreground hover:text-danger rounded transition-colors"
                            title="Delete"
                        >
                            <Trash2 class="w-4 h-4" />
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add/Edit Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
            <div class="bg-card rounded-xl max-w-md w-full shadow-2xl overflow-hidden border border-border animate-fadeIn">
                <div class="p-6 border-b border-border flex items-center justify-between">
                    <h3 class="text-lg font-bold text-foreground">
                        {{ editingId ? 'Edit Brand' : 'Create Brand' }}
                    </h3>
                    <button @click="closeModal" class="text-muted-foreground hover:text-foreground p-1">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <form @submit.prevent="saveBrand" class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-foreground mb-1">Brand Name *</label>
                        <input
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="e.g. SafeCell Botanicals"
                            class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-foreground mb-1">Logo URL</label>
                        <input
                            v-model="form.logo"
                            type="text"
                            placeholder="/storage/brands/brand-1.png"
                            class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-foreground mb-1">Description</label>
                        <textarea
                            v-model="form.description"
                            rows="2"
                            placeholder="Short overview of the brand"
                            class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                        ></textarea>
                    </div>

                    <div>
                        <label class="flex items-center space-x-2 text-xs font-medium text-foreground cursor-pointer">
                            <input v-model="form.status" type="checkbox" class="rounded accent-primary focus:ring-0" />
                            <span>Active Brand</span>
                        </label>
                    </div>

                    <div class="pt-4 border-t border-border flex items-center justify-end space-x-3">
                        <button
                            type="button"
                            @click="closeModal"
                            class="px-4 py-2 text-sm text-muted-foreground hover:text-foreground font-medium"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="saving"
                            class="px-5 py-2 bg-primary hover:bg-primary/90 text-primary-foreground rounded-lg text-sm font-medium transition-colors flex items-center space-x-2 disabled:opacity-50"
                        >
                            <Loader2 v-if="saving" class="w-4 h-4 animate-spin" />
                            <span>{{ saving ? 'Saving...' : 'Save Brand' }}</span>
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
import { Plus, Edit2, Trash2, X, Loader2 } from '@lucide/vue';

const toast = useToastStore();
const brands = ref([]);
const loading = ref(true);
const showModal = ref(false);
const saving = ref(false);
const editingId = ref(null);

const form = ref({
    name: '',
    logo: '',
    description: '',
    status: true,
});

async function fetchBrands() {
    loading.value = true;
    try {
        const res = await adminService.getBrands();
        brands.value = res.data.data;
    } catch (err) {
        toast.error('Failed to load brands');
    } finally {
        loading.value = false;
    }
}

function openModal(brand = null) {
    if (brand) {
        editingId.value = brand.id;
        form.value = {
            name: brand.name,
            logo: brand.logo || '',
            description: brand.description || '',
            status: brand.status !== undefined ? !!brand.status : true,
        };
    } else {
        editingId.value = null;
        form.value = {
            name: '',
            logo: '',
            description: '',
            status: true,
        };
    }
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
    editingId.value = null;
}

async function saveBrand() {
    saving.value = true;
    try {
        if (editingId.value) {
            await adminService.updateBrand(editingId.value, form.value);
            toast.success('Brand updated successfully');
        } else {
            await adminService.createBrand(form.value);
            toast.success('Brand created successfully');
        }
        closeModal();
        await fetchBrands();
    } catch (err) {
        toast.error(err.response?.data?.message || 'Error saving brand');
    } finally {
        saving.value = false;
    }
}

async function deleteBrand(id) {
    if (!confirm('Are you sure you want to delete this brand?')) return;
    try {
        await adminService.deleteBrand(id);
        toast.success('Brand deleted');
        await fetchBrands();
    } catch (err) {
        toast.error(err.response?.data?.message || 'Error deleting brand');
    }
}

onMounted(() => {
    fetchBrands();
});
</script>
