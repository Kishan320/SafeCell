<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323]">Marketing Banners</h1>
                <p class="text-sm text-[#726161] mt-1">Manage hero slider visuals and promotional showcase tiles</p>
            </div>
            <button
                @click="openModal()"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg text-sm font-medium bg-[#C77D87] text-white hover:bg-[#B26772] transition-colors cursor-pointer"
            >
                <Plus class="w-4 h-4" />
                <span>Add Banner</span>
            </button>
        </div>

        <!-- Banners Grid -->
        <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div v-for="n in 4" :key="n" class="bg-white rounded-xl border border-[#F0E4E2] overflow-hidden">
                <div class="skeleton-wave aspect-[16/7] bg-[#F9F2F0]"></div>
                <div class="p-5 space-y-2">
                    <div class="skeleton-wave h-4 rounded bg-[#F9F2F0] w-40"></div>
                    <div class="skeleton-wave h-3 rounded bg-[#F9F2F0] w-56"></div>
                    <div class="skeleton-wave h-2 rounded bg-[#F9F2F0] w-32"></div>
                    <div class="pt-4 mt-4 border-t border-[#F6ECEA] flex items-center justify-between">
                        <div class="skeleton-wave h-3 rounded bg-[#F9F2F0] w-24"></div>
                        <div class="flex items-center gap-2">
                            <div class="skeleton-wave h-6 w-6 rounded bg-[#F9F2F0]"></div>
                            <div class="skeleton-wave h-6 w-6 rounded bg-[#F9F2F0]"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-else-if="banners.length === 0" class="rounded-xl border border-dashed border-[#E6D6D3] bg-white py-14 px-6 text-center">
            <div class="w-12 h-12 mx-auto rounded-full bg-[#F9F2F0] flex items-center justify-center text-[#C77D87]">
                <ImageIcon class="w-6 h-6" />
            </div>
            <h3 class="font-serif text-lg font-semibold text-[#292323] mt-4">No banners found</h3>
            <p class="text-sm text-[#726161] mt-1">Click "Add Banner" to upload campaign creatives.</p>
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div
                v-for="banner in banners"
                :key="banner.id"
                class="bg-white rounded-xl border border-[#F0E4E2] overflow-hidden flex flex-col justify-between transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md"
            >
                <div class="relative aspect-[16/7] bg-[#F9F2F0] overflow-hidden">
                    <img :src="banner.image" :alt="banner.title || 'Banner'" class="w-full h-full object-cover" />
                    <div class="absolute top-3 left-3 flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium uppercase tracking-wide bg-[#292323]/60 text-white backdrop-blur-sm">
                            {{ banner.banner_type }}
                        </span>
                        <span :class="banner.status ? 'bg-[#EAF6F1]/90 text-[#26966F]' : 'bg-[#FCEEEE]/90 text-[#DC5656]'" class="px-2.5 py-0.5 rounded-full text-[11px] font-medium uppercase tracking-wide backdrop-blur-sm">
                            {{ banner.status ? 'Active' : 'Hidden' }}
                        </span>
                    </div>
                </div>

                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="font-serif text-lg font-semibold text-[#292323]">{{ banner.title || 'Untitled Banner' }}</h3>
                        <p class="text-sm text-[#726161] mt-1">{{ banner.subtitle || 'No subtitle provided' }}</p>
                        <p v-if="banner.url" class="text-[11px] font-mono text-[#9A8989] mt-2 truncate">Link: {{ banner.url }}</p>
                    </div>

                    <div class="pt-4 mt-4 border-t border-[#F6ECEA] flex items-center justify-between text-xs text-[#726161]">
                        <span>Sort Order: <span class="tabular-nums">{{ banner.sort_order }}</span></span>
                        <div class="flex items-center gap-1.5">
                            <button
                                @click="openModal(banner)"
                                class="p-1.5 rounded-lg text-[#726161] hover:bg-[#F9F2F0] hover:text-[#B26772] transition-colors cursor-pointer"
                                title="Edit"
                            >
                                <Edit2 class="w-4 h-4" />
                            </button>
                            <button
                                @click="deleteBanner(banner.id)"
                                class="p-1.5 rounded-lg text-[#DC5656] hover:bg-[#FCEEEE] transition-colors cursor-pointer"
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
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#292323]/40 backdrop-blur-sm">
            <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl max-h-[90vh] overflow-y-auto border border-[#F0E4E2] animate-fadeIn">
                <div class="p-6 border-b border-[#F0E4E2] flex items-center justify-between">
                    <h3 class="font-serif text-xl font-semibold text-[#292323]">
                        {{ editingId ? 'Edit Banner' : 'Create Banner' }}
                    </h3>
                    <button @click="closeModal" class="text-[#9A8989] hover:text-[#292323] hover:bg-[#F9F2F0] p-1.5 rounded-lg transition-colors cursor-pointer">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <form @submit.prevent="saveBanner" class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-[#726161] mb-1.5">Title</label>
                        <input
                            v-model="form.title"
                            type="text"
                            placeholder="e.g. Pure Botanical Elixirs"
                            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#726161] mb-1.5">Subtitle</label>
                        <input
                            v-model="form.subtitle"
                            type="text"
                            placeholder="e.g. Up to 40% off on all serums"
                            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                        />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-[#726161] mb-1.5">Banner Type *</label>
                            <select
                                v-model="form.banner_type"
                                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                            >
                                <option value="hero">Hero Slider</option>
                                <option value="section">Section Promo</option>
                                <option value="topside">Topside Announcement</option>
                                <option value="footer">Footer Promo</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-[#726161] mb-1.5">Sort Order</label>
                            <input
                                v-model.number="form.sort_order"
                                type="number"
                                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm tabular-nums text-[#292323] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                            />
                        </div>
                    </div>

                    <ImageUploader
                        v-model="form.image"
                        type="banner"
                        label="Banner Image"
                        required
                    />

                    <div>
                        <label class="block text-xs font-medium text-[#726161] mb-1.5">Click Action URL</label>
                        <input
                            v-model="form.url"
                            type="text"
                            placeholder="/shop?category=face-serums"
                            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                        />
                    </div>

                    <div>
                        <label class="flex items-center gap-2.5 text-sm font-medium text-[#292323] cursor-pointer">
                            <input v-model="form.status" type="checkbox" class="rounded accent-[#C77D87] focus:ring-0" />
                            <span>Active & Displayed on Storefront</span>
                        </label>
                    </div>

                    <div class="pt-4 border-t border-[#F6ECEA] flex items-center justify-end gap-3">
                        <button
                            type="button"
                            @click="closeModal"
                            class="px-4 py-2 rounded-lg text-sm font-medium text-[#726161] hover:bg-[#F9F2F0] transition-colors cursor-pointer"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="saving"
                            class="px-5 py-2.5 rounded-lg text-sm font-medium bg-[#C77D87] text-white hover:bg-[#B26772] transition-colors inline-flex items-center gap-2 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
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
import ImageUploader from '@/components/common/ImageUploader.vue';
import { useToastStore } from '@/stores/toastStore';
import { Plus, Edit2, Trash2, X, Loader2, Image as ImageIcon } from 'lucide-vue-next';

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
        banners.value = res.data;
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
