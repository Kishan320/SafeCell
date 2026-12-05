<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] leading-tight">Categories</h1>
                <p class="text-sm text-[#726161] mt-1">Manage skincare and beauty product taxonomy</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <button
                    type="button"
                    @click="openModal()"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-medium bg-[#292323] text-white hover:bg-[#3F3636] transition-colors cursor-pointer"
                >
                    <Plus class="w-4 h-4" />
                    <span>Add Category</span>
                </button>
            </div>
        </div>

        <!-- Category Table Card -->
        <div class="bg-white rounded-xl border border-[#F0E4E2] overflow-hidden">
            <div class="p-4 border-b border-[#F0E4E2]">
                <p class="text-xs text-[#726161]">
                    Total Categories:
                    <span class="font-semibold text-[#292323] tabular-nums">{{ categories.length }}</span>
                </p>
            </div>

            <div v-if="loading" class="p-6 space-y-4">
                <div class="skeleton-wave h-10 rounded-lg bg-[#F5E8E6]"></div>
                <div class="divide-y divide-[#F6ECEA]">
                    <div v-for="n in 6" :key="n" class="flex items-center gap-4 py-4">
                        <div class="skeleton-wave h-10 w-10 rounded-lg bg-[#F5E8E6] shrink-0"></div>
                        <div class="flex-1 space-y-2">
                            <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-40"></div>
                            <div class="skeleton-wave h-2 rounded bg-[#F5E8E6] w-16"></div>
                        </div>
                        <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-24 hidden md:block"></div>
                        <div class="skeleton-wave h-5 w-16 rounded-full bg-[#F5E8E6] hidden md:block"></div>
                        <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-10 hidden md:block"></div>
                        <div class="skeleton-wave h-5 w-16 rounded-full bg-[#F5E8E6]"></div>
                        <div class="flex gap-1">
                            <div class="skeleton-wave h-6 w-6 rounded bg-[#F5E8E6]"></div>
                            <div class="skeleton-wave h-6 w-6 rounded bg-[#F5E8E6]"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else-if="categories.length === 0" class="p-6">
                <div class="flex flex-col items-center justify-center text-center py-14 px-6 rounded-xl border border-dashed border-[#E6D6D3] bg-white">
                    <div class="w-12 h-12 rounded-full bg-[#F9F2F0] flex items-center justify-center text-[#C77D87] mb-4">
                        <FolderTree class="w-6 h-6" />
                    </div>
                    <h3 class="font-serif text-2xl font-semibold text-[#292323]">No categories yet</h3>
                    <p class="text-sm text-[#726161] max-w-md mt-2 leading-relaxed">Click "Add Category" to create your first collection.</p>
                </div>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm text-[#292323]">
                    <thead>
                        <tr class="border-b border-[#F0E4E2] bg-[#FDF9F8]">
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Category</th>
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Slug</th>
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Products</th>
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Priority</th>
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Status</th>
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] text-right whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F6ECEA]">
                        <tr v-for="cat in categories" :key="cat.id" class="hover:bg-[#FDF9F8] transition-colors">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-[#F9F2F0] border border-[#F0E4E2] flex items-center justify-center overflow-hidden shrink-0">
                                        <img v-if="cat.image" :src="cat.image" class="w-full h-full object-cover" />
                                        <span v-else class="text-lg">🌿</span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-[#292323]">{{ cat.name }}</p>
                                        <span v-if="cat.is_featured" class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-[#FBF3E4] text-[#C98722]">Featured</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3.5 font-mono text-xs text-[#726161]">
                                /{{ cat.slug }}
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium tabular-nums bg-[#F9F2F0] text-[#726161]">
                                    {{ cat.products_count ?? 0 }} items
                                </span>
                            </td>
                            <td class="px-6 py-3.5 tabular-nums">
                                {{ cat.priority }}
                            </td>
                            <td class="px-6 py-3.5">
                                <span :class="cat.status ? 'bg-[#EAF6F1] text-[#26966F]' : 'bg-[#FCEEEE] text-[#DC5656]'" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium capitalize">
                                    {{ cat.status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <button
                                        type="button"
                                        @click="openModal(cat)"
                                        class="p-1.5 rounded-lg border border-[#E6D6D3] text-[#292323] hover:border-[#C77D87] hover:text-[#B26772] transition-colors cursor-pointer"
                                        title="Edit"
                                    >
                                        <Edit2 class="w-3.5 h-3.5" />
                                    </button>
                                    <button
                                        type="button"
                                        @click="deleteCategory(cat.id)"
                                        class="p-1.5 rounded-lg text-[#DC5656] hover:bg-[#FCEEEE] transition-colors cursor-pointer"
                                        title="Delete"
                                    >
                                        <Trash2 class="w-3.5 h-3.5" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add/Edit Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">
            <div class="fixed inset-0 bg-[#292323]/40 backdrop-blur-sm" @click="closeModal"></div>
            <div class="relative z-10 bg-white rounded-2xl max-w-md w-full shadow-2xl overflow-hidden border border-[#F0E4E2] max-h-[90vh] flex flex-col animate-fadeIn">
                <div class="px-6 py-4 border-b border-[#F0E4E2] flex items-start justify-between gap-4 shrink-0">
                    <h3 class="font-serif text-2xl font-semibold text-[#292323] leading-tight">
                        {{ editingId ? 'Edit Category' : 'Create Category' }}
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

                <form @submit.prevent="saveCategory" class="px-6 py-5 overflow-y-auto flex-1 space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-[#726161] mb-1.5">Name *</label>
                        <input
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="e.g. Face Serums"
                            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                        />
                    </div>

                    <ImageUploader
                        v-model="form.image"
                        type="category"
                        label="Category Image"
                    />

                    <div>
                        <label class="block text-xs font-medium text-[#726161] mb-1.5">Description</label>
                        <textarea
                            v-model="form.description"
                            rows="2"
                            placeholder="Brief description of this collection"
                            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                        ></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-[#726161] mb-1.5">Priority</label>
                            <input
                                v-model.number="form.priority"
                                type="number"
                                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                            />
                        </div>
                        <div class="flex flex-col justify-end gap-2.5 pb-1">
                            <label class="flex items-center gap-2 text-sm font-medium text-[#292323] cursor-pointer">
                                <input v-model="form.is_featured" type="checkbox" class="accent-[#C77D87]" />
                                <span>Featured on Home</span>
                            </label>
                            <label class="flex items-center gap-2 text-sm font-medium text-[#292323] cursor-pointer">
                                <input v-model="form.status" type="checkbox" class="accent-[#C77D87]" />
                                <span>Active</span>
                            </label>
                        </div>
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
                            <span>{{ saving ? 'Saving...' : 'Save Category' }}</span>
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
import { Edit2, FolderTree, Loader2, Plus, Trash2, X } from 'lucide-vue-next';

const toast = useToastStore();
const categories = ref([]);
const loading = ref(true);
const showModal = ref(false);
const saving = ref(false);
const editingId = ref(null);

const form = ref({
    name: '',
    image: '',
    description: '',
    priority: 0,
    is_featured: false,
    status: true,
});

async function fetchCategories() {
    loading.value = true;
    try {
        const res = await adminService.getCategories();
        categories.value = res.data;
    } catch (err) {
        toast.error('Failed to load categories');
    } finally {
        loading.value = false;
    }
}

function openModal(cat = null) {
    if (cat) {
        editingId.value = cat.id;
        form.value = {
            name: cat.name,
            image: cat.image || '',
            description: cat.description || '',
            priority: cat.priority || 0,
            is_featured: !!cat.is_featured,
            status: cat.status !== undefined ? !!cat.status : true,
        };
    } else {
        editingId.value = null;
        form.value = {
            name: '',
            image: '',
            description: '',
            priority: 0,
            is_featured: false,
            status: true,
        };
    }
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
    editingId.value = null;
}

async function saveCategory() {
    saving.value = true;
    try {
        if (editingId.value) {
            await adminService.updateCategory(editingId.value, form.value);
            toast.success('Category updated successfully');
        } else {
            await adminService.createCategory(form.value);
            toast.success('Category created successfully');
        }
        closeModal();
        await fetchCategories();
    } catch (err) {
        toast.error(err.response?.data?.message || 'Error saving category');
    } finally {
        saving.value = false;
    }
}

async function deleteCategory(id) {
    if (!confirm('Are you sure you want to delete this category?')) return;
    try {
        await adminService.deleteCategory(id);
        toast.success('Category deleted');
        await fetchCategories();
    } catch (err) {
        toast.error(err.response?.data?.message || 'Error deleting category');
    }
}

onMounted(() => {
    fetchCategories();
});
</script>
