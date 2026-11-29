<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Categories</h1>
                <p class="text-sm text-muted-foreground">Manage skincare and beauty product taxonomy</p>
            </div>
            <button
                @click="openModal()"
                class="inline-flex items-center justify-center space-x-2 px-5 py-2.5 bg-primary hover:bg-primary/90 text-primary-foreground rounded-lg text-sm font-medium transition-colors shadow-sm"
            >
                <Plus class="w-4 h-4" />
                <span>Add Category</span>
            </button>
        </div>

        <!-- Category Table Card -->
        <div class="bg-card rounded-xl shadow-sm border border-border overflow-hidden">
            <div class="p-4 border-b border-border flex items-center justify-between">
                <p class="text-sm font-medium text-muted-foreground">Total Categories: {{ categories.length }}</p>
            </div>

            <div v-if="loading" class="p-12 text-center">
                <Loader2 class="w-8 h-8 animate-spin text-primary mx-auto mb-2" />
                <p class="text-sm text-muted-foreground">Loading categories...</p>
            </div>

            <div v-else-if="categories.length === 0" class="p-12 text-center text-muted-foreground">
                No categories found. Click "Add Category" to create one.
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm text-foreground">
                    <thead class="bg-muted text-xs uppercase text-muted-foreground font-semibold tracking-wider border-b border-border">
                        <tr>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Slug</th>
                            <th class="px-6 py-4">Products</th>
                            <th class="px-6 py-4">Priority</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <tr v-for="cat in categories" :key="cat.id" class="hover:bg-muted transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-lg bg-muted border border-border flex items-center justify-center overflow-hidden shrink-0">
                                        <img v-if="cat.image" :src="cat.image" class="w-full h-full object-cover" />
                                        <span v-else class="text-lg">🌿</span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-foreground">{{ cat.name }}</p>
                                        <span v-if="cat.is_featured" class="text-[10px] font-semibold uppercase tracking-wider text-warning bg-warning-bg px-1.5 py-0.5 rounded-full">Featured</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-mono text-xs text-muted-foreground">
                                {{ cat.slug }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-muted text-foreground">
                                    {{ cat.products_count ?? 0 }} items
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                {{ cat.priority }}
                            </td>
                            <td class="px-6 py-4">
                                <span :class="cat.status ? 'bg-positive-bg text-positive' : 'bg-danger-bg text-danger'" class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize">
                                    {{ cat.status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button
                                    @click="openModal(cat)"
                                    class="p-1.5 hover:bg-muted text-muted-foreground hover:text-foreground rounded transition-colors"
                                    title="Edit"
                                >
                                    <Edit2 class="w-4 h-4" />
                                </button>
                                <button
                                    @click="deleteCategory(cat.id)"
                                    class="p-1.5 hover:bg-danger-bg text-muted-foreground hover:text-danger rounded transition-colors"
                                    title="Delete"
                                >
                                    <Trash2 class="w-4 h-4" />
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add/Edit Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
            <div class="bg-card rounded-xl max-w-md w-full shadow-2xl overflow-hidden border border-border animate-fadeIn">
                <div class="p-6 border-b border-border flex items-center justify-between">
                    <h3 class="text-lg font-bold text-foreground">
                        {{ editingId ? 'Edit Category' : 'Create Category' }}
                    </h3>
                    <button @click="closeModal" class="text-muted-foreground hover:text-foreground p-1">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <form @submit.prevent="saveCategory" class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-foreground mb-1">Name *</label>
                        <input
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="e.g. Face Serums"
                            class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-foreground mb-1">Image URL</label>
                        <input
                            v-model="form.image"
                            type="text"
                            placeholder="/storage/banners/category-serums.png"
                            class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-foreground mb-1">Description</label>
                        <textarea
                            v-model="form.description"
                            rows="2"
                            placeholder="Brief description of this collection"
                            class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                        ></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-foreground mb-1">Priority</label>
                            <input
                                v-model.number="form.priority"
                                type="number"
                                class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                            />
                        </div>
                        <div class="flex flex-col justify-end">
                            <label class="flex items-center space-x-2 text-xs font-medium text-foreground mb-2 cursor-pointer">
                                <input v-model="form.is_featured" type="checkbox" class="rounded accent-primary focus:ring-0" />
                                <span>Featured on Home</span>
                            </label>
                            <label class="flex items-center space-x-2 text-xs font-medium text-foreground cursor-pointer">
                                <input v-model="form.status" type="checkbox" class="rounded accent-primary focus:ring-0" />
                                <span>Active</span>
                            </label>
                        </div>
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
import { useToastStore } from '@/stores/toastStore';
import { Plus, Edit2, Trash2, X, Loader2 } from '@lucide/vue';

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
        categories.value = res.data.data;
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
