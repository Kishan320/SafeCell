<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Marketing Banners</h1>
                <p class="text-sm text-muted-foreground">Manage hero slider visuals and promotional showcase tiles</p>
            </div>
            <button
                @click="openModal()"
                class="inline-flex items-center justify-center space-x-2 px-5 py-2.5 bg-primary hover:bg-primary/90 text-primary-foreground rounded-lg text-sm font-medium transition-colors shadow-sm"
            >
                <Plus class="w-4 h-4" />
                <span>Add Banner</span>
            </button>
        </div>

        <!-- Banners Grid -->
        <div v-if="loading" class="p-12 text-center bg-card rounded-xl border border-border">
            <Loader2 class="w-8 h-8 animate-spin text-primary mx-auto mb-2" />
            <p class="text-sm text-muted-foreground">Loading banners...</p>
        </div>

        <div v-else-if="banners.length === 0" class="p-12 text-center bg-card rounded-xl border border-border text-muted-foreground">
            No banners found. Click "Add Banner" to upload campaign creatives.
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div
                v-for="banner in banners"
                :key="banner.id"
                class="card-hover bg-card rounded-xl border border-border shadow-sm overflow-hidden flex flex-col justify-between"
            >
                <div class="relative aspect-[16/7] bg-muted overflow-hidden">
                    <img :src="banner.image" :alt="banner.title || 'Banner'" class="w-full h-full object-cover" />
                    <div class="absolute top-3 left-3 flex items-center space-x-2">
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-black/60 text-white backdrop-blur-sm">
                            {{ banner.banner_type }}
                        </span>
                        <span :class="banner.status ? 'bg-positive-bg text-positive' : 'bg-danger-bg text-danger'" class="px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider backdrop-blur-sm">
                            {{ banner.status ? 'Active' : 'Hidden' }}
                        </span>
                    </div>
                </div>

                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-foreground text-base">{{ banner.title || 'Untitled Banner' }}</h3>
                        <p class="text-xs text-muted-foreground mt-1">{{ banner.subtitle || 'No subtitle provided' }}</p>
                        <p v-if="banner.url" class="text-xs text-muted-foreground font-mono mt-2 truncate">Link: {{ banner.url }}</p>
                    </div>

                    <div class="pt-4 mt-4 border-t border-border flex items-center justify-between text-xs text-muted-foreground">
                        <span>Sort Order: {{ banner.sort_order }}</span>
                        <div class="flex items-center space-x-2">
                            <button
                                @click="openModal(banner)"
                                class="p-1.5 hover:bg-muted text-muted-foreground hover:text-foreground rounded transition-colors"
                                title="Edit"
                            >
                                <Edit2 class="w-4 h-4" />
                            </button>
                            <button
                                @click="deleteBanner(banner.id)"
                                class="p-1.5 hover:bg-danger-bg text-muted-foreground hover:text-danger rounded transition-colors"
                                title="Delete"
                            >
                                <Trash2 class="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add/Edit Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
            <div class="bg-card rounded-xl max-w-lg w-full shadow-2xl overflow-hidden border border-border animate-fadeIn">
                <div class="p-6 border-b border-border flex items-center justify-between">
                    <h3 class="text-lg font-bold text-foreground">
                        {{ editingId ? 'Edit Banner' : 'Create Banner' }}
                    </h3>
                    <button @click="closeModal" class="text-muted-foreground hover:text-foreground p-1">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <form @submit.prevent="saveBanner" class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-foreground mb-1">Title</label>
                        <input
                            v-model="form.title"
                            type="text"
                            placeholder="e.g. Pure Botanical Elixirs"
                            class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-foreground mb-1">Subtitle</label>
                        <input
                            v-model="form.subtitle"
                            type="text"
                            placeholder="e.g. Up to 40% off on all serums"
                            class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                        />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-foreground mb-1">Banner Type *</label>
                            <select
                                v-model="form.banner_type"
                                class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                            >
                                <option value="hero">Hero Slider</option>
                                <option value="section">Section Promo</option>
                                <option value="topside">Topside Announcement</option>
                                <option value="footer">Footer Promo</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-foreground mb-1">Sort Order</label>
                            <input
                                v-model.number="form.sort_order"
                                type="number"
                                class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                            />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-foreground mb-1">Image URL *</label>
                        <input
                            v-model="form.image"
                            type="text"
                            required
                            placeholder="/storage/banners/hero-banner-1.png"
                            class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-foreground mb-1">Click Action URL</label>
                        <input
                            v-model="form.url"
                            type="text"
                            placeholder="/shop?category=face-serums"
                            class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                        />
                    </div>

                    <div>
                        <label class="flex items-center space-x-2 text-xs font-medium text-foreground cursor-pointer">
                            <input v-model="form.status" type="checkbox" class="rounded accent-primary focus:ring-0" />
                            <span>Active & Displayed on Storefront</span>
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
                            <span>{{ saving ? 'Saving...' : 'Save Banner' }}</span>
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
const banners = ref([]);
const loading = ref(true);
const showModal = ref(false);
const saving = ref(false);
const editingId = ref(null);

const form = ref({
    title: '',
    subtitle: '',
    banner_type: 'hero',
    image: '',
    url: '',
    sort_order: 0,
    status: true,
});

async function fetchBanners() {
    loading.value = true;
    try {
        const res = await adminService.getBanners();
        banners.value = res.data.data;
    } catch (err) {
        toast.error('Failed to load banners');
    } finally {
        loading.value = false;
    }
}

function openModal(banner = null) {
    if (banner) {
        editingId.value = banner.id;
        form.value = {
            title: banner.title || '',
            subtitle: banner.subtitle || '',
            banner_type: banner.banner_type || 'hero',
            image: banner.image || '',
            url: banner.url || '',
            sort_order: banner.sort_order || 0,
            status: banner.status !== undefined ? !!banner.status : true,
        };
    } else {
        editingId.value = null;
        form.value = {
            title: '',
            subtitle: '',
            banner_type: 'hero',
            image: '',
            url: '',
            sort_order: 0,
            status: true,
        };
    }
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
    editingId.value = null;
}

async function saveBanner() {
    saving.value = true;
    try {
        if (editingId.value) {
            await adminService.updateBanner(editingId.value, form.value);
            toast.success('Banner updated successfully');
        } else {
            await adminService.createBanner(form.value);
            toast.success('Banner created successfully');
        }
        closeModal();
        await fetchBanners();
    } catch (err) {
        toast.error(err.response?.data?.message || 'Error saving banner');
    } finally {
        saving.value = false;
    }
}

async function deleteBanner(id) {
    if (!confirm('Are you sure you want to delete this banner?')) return;
    try {
        await adminService.deleteBanner(id);
        toast.success('Banner deleted');
        await fetchBanners();
    } catch (err) {
        toast.error(err.response?.data?.message || 'Error deleting banner');
    }
}

onMounted(() => {
    fetchBanners();
});
</script>
