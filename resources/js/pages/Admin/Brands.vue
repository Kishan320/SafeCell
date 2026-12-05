<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] leading-tight">Brands</h1>
                <p class="text-sm text-[#726161] mt-1">Manage partner skincare and cosmetics brands</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <button
                    type="button"
                    @click="openModal()"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-medium bg-[#292323] text-white hover:bg-[#3F3636] transition-colors cursor-pointer"
                >
                    <Plus class="w-4 h-4" />
                    <span>Add Brand</span>
                </button>
            </div>
        </div>

        <!-- Brands Grid -->
        <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <div v-for="n in 6" :key="n" class="bg-white p-5 rounded-xl border border-[#F0E4E2] space-y-4">
                <div class="flex items-start justify-between">
                    <div class="skeleton-wave h-14 w-14 rounded-lg bg-[#F5E8E6]"></div>
                    <div class="skeleton-wave h-5 w-16 rounded-full bg-[#F5E8E6]"></div>
                </div>
                <div class="space-y-2">
                    <div class="skeleton-wave h-4 rounded bg-[#F5E8E6] w-28"></div>
                    <div class="skeleton-wave h-2 rounded bg-[#F5E8E6] w-20"></div>
                    <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-full"></div>
                    <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-3/4"></div>
                </div>
                <div class="pt-4 border-t border-[#F0E4E2]">
                    <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-24"></div>
                </div>
            </div>
        </div>

        <div v-else-if="brands.length === 0" class="p-6">
            <div class="flex flex-col items-center justify-center text-center py-14 px-6 rounded-xl border border-dashed border-[#E6D6D3] bg-white">
                <div class="w-12 h-12 rounded-full bg-[#F9F2F0] flex items-center justify-center text-[#C77D87] mb-4">
                    <Sparkles class="w-6 h-6" />
                </div>
                <h3 class="font-serif text-2xl font-semibold text-[#292323]">No brands yet</h3>
                <p class="text-sm text-[#726161] max-w-md mt-2 leading-relaxed">Click "Add Brand" to create your first partner brand.</p>
            </div>
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <div
                v-for="brand in brands"
                :key="brand.id"
                class="bg-white p-5 rounded-xl border border-[#F0E4E2] flex flex-col justify-between transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-[#E2CBC7]"
            >
                <div>
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-14 h-14 rounded-lg bg-[#F9F2F0] border border-[#F0E4E2] p-2 flex items-center justify-center overflow-hidden">
                            <img v-if="brand.logo" :src="brand.logo" :alt="brand.name" class="max-w-full max-h-full object-contain rounded" />
                            <span v-else class="font-serif text-lg font-semibold text-[#292323]">{{ brand.name.charAt(0) }}</span>
                        </div>
                        <span :class="brand.status ? 'bg-[#EAF6F1] text-[#26966F]' : 'bg-[#FCEEEE] text-[#DC5656]'" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium">
                            {{ brand.status ? 'Active' : 'Inactive' }}
                        </span>
                    </div>

                    <h3 class="font-serif text-xl font-semibold text-[#292323]">{{ brand.name }}</h3>
                    <p class="text-xs text-[#726161] font-mono mt-0.5 mb-2">/{{ brand.slug }}</p>
                    <p class="text-sm text-[#3F3636] leading-relaxed line-clamp-2 mb-4">{{ brand.description || 'No description provided.' }}</p>
                </div>

                <div class="pt-4 border-t border-[#F6ECEA] flex items-center justify-between text-xs text-[#726161]">
                    <span class="tabular-nums">{{ brand.products_count ?? 0 }} Products</span>
                    <div class="inline-flex items-center gap-1.5">
                        <button
                            type="button"
                            @click="openModal(brand)"
                            class="p-1.5 rounded-lg border border-[#E6D6D3] text-[#292323] hover:border-[#C77D87] hover:text-[#B26772] transition-colors cursor-pointer"
                            title="Edit"
                        >
                            <Edit2 class="w-3.5 h-3.5" />
                        </button>
                        <button
                            type="button"
                            @click="deleteBrand(brand.id)"
                            class="p-1.5 rounded-lg text-[#DC5656] hover:bg-[#FCEEEE] transition-colors cursor-pointer"
                            title="Delete"
                        >
                            <Trash2 class="w-3.5 h-3.5" />
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add/Edit Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">
            <div class="fixed inset-0 bg-[#292323]/40 backdrop-blur-sm" @click="closeModal"></div>
            <div class="relative z-10 bg-white rounded-2xl max-w-md w-full shadow-2xl overflow-hidden border border-[#F0E4E2] max-h-[90vh] flex flex-col animate-fadeIn">
                <div class="px-6 py-4 border-b border-[#F0E4E2] flex items-start justify-between gap-4 shrink-0">
                    <h3 class="font-serif text-2xl font-semibold text-[#292323] leading-tight">
                        {{ editingId ? 'Edit Brand' : 'Create Brand' }}
                    </h3>
                    <button
                        type="button"
                        aria-label="Close modal"
                        @click="closeModal"
                        class="p-2 -mr-2 rounded-lg text-[#726161] hover:text-[#292323] hover:bg-[#F9F2F0] transition-colors cursor-pointer"
                    >
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <form @submit.prevent="saveBrand" class="px-6 py-5 overflow-y-auto flex-1 space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-[#726161] mb-1.5">Brand Name *</label>
                        <input
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="e.g. SafeCell Botanicals"
                            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                        />
                    </div>

                    <ImageUploader
                        v-model="form.logo"
                        type="brand"
                        label="Brand Logo"
                    />

                    <div>
                        <label class="block text-xs font-medium text-[#726161] mb-1.5">Description</label>
                        <textarea
                            v-model="form.description"
                            rows="2"
                            placeholder="Short overview of the brand"
                            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                        ></textarea>
                    </div>

                    <div>
                        <label class="flex items-center gap-2 text-sm font-medium text-[#292323] cursor-pointer">
                            <input v-model="form.status" type="checkbox" class="accent-[#C77D87]" />
                            <span>Active Brand</span>
                        </label>
                    </div>

                    <div class="pt-4 border-t border-[#F0E4E2] flex items-center justify-end gap-2.5">
                        <button
                            type="button"
                            @click="closeModal"
                            class="px-5 py-2.5 rounded-lg text-sm font-medium bg-white text-[#292323] border border-[#E4D3CF] hover:border-[#C77D87] hover:text-[#B26772] transition-colors cursor-pointer"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="saving"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-medium bg-[#C77D87] text-white hover:bg-[#B26772] transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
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
import ImageUploader from '@/components/common/ImageUploader.vue';
import { useToastStore } from '@/stores/toastStore';
import { Edit2, Loader2, Plus, Sparkles, Trash2, X } from 'lucide-vue-next';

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
        brands.value = res.data;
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
