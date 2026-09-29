<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-serif text-2xl font-bold text-charcoal">Review Moderation</h1>
                <p class="text-sm text-neutral-500">Approve or reject customer product ratings and testimonials</p>
            </div>

            <!-- Status Tabs -->
            <div class="flex items-center space-x-2">
                <button
                    v-for="st in ['all', 'pending', 'approved', 'rejected']"
                    :key="st"
                    @click="filterStatus = st; fetchReviews(1)"
                    :class="filterStatus === st ? 'bg-charcoal text-white' : 'bg-white text-neutral-600 border border-neutral-200 hover:bg-warm-ivory'"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium uppercase tracking-wider capitalize transition-colors"
                >
                    {{ st }}
                </button>
            </div>
        </div>

        <!-- Reviews Table Card -->
        <div class="bg-white rounded-xl shadow-sm border border-neutral-100 overflow-hidden">
            <div v-if="loading" class="p-12 text-center">
                <Loader2 class="w-8 h-8 animate-spin text-charcoal mx-auto mb-2" />
                <p class="text-sm text-neutral-500">Loading reviews...</p>
            </div>

            <div v-else-if="reviews.length === 0" class="p-12 text-center text-neutral-500">
                No reviews found for the selected status.
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm text-neutral-600">
                    <thead class="bg-warm-ivory text-xs uppercase text-neutral-500 font-semibold tracking-wider border-b border-neutral-200">
                        <tr>
                            <th class="px-6 py-4">Product</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Rating & Review</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Moderation</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        <tr v-for="rev in reviews" :key="rev.id" class="hover:bg-cream/40 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-lg bg-warm-ivory border border-neutral-100 overflow-hidden shrink-0">
                                        <img v-if="rev.product?.thumbnail" :src="rev.product.thumbnail" class="w-full h-full object-cover" />
                                        <span v-else class="text-sm p-1">🧴</span>
                                    </div>
                                    <p class="font-medium text-charcoal text-xs line-clamp-1 max-w-[180px]">
                                        {{ rev.product ? rev.product.name : 'Product #' + rev.product_id }}
                                    </p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-charcoal text-xs">{{ rev.user ? rev.user.name : 'Customer' }}</p>
                                <p class="text-[11px] text-neutral-400">{{ rev.user ? rev.user.email : '' }}</p>
                            </td>
                            <td class="px-6 py-4 max-w-xs">
                                <div class="flex items-center space-x-1 text-amber-500 mb-1">
                                    <Star
                                        v-for="s in 5"
                                        :key="s"
                                        :class="s <= rev.rating ? 'fill-amber-400 text-amber-400' : 'text-neutral-200'"
                                        class="w-3.5 h-3.5"
                                    />
                                    <span class="text-xs font-bold text-charcoal ml-1">{{ rev.rating }}</span>
                                </div>
                                <p v-if="rev.title" class="font-medium text-charcoal text-xs">{{ rev.title }}</p>
                                <p class="text-xs text-neutral-600 line-clamp-2">{{ rev.comment }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs text-neutral-500 whitespace-nowrap">
                                {{ formatDate(rev.created_at) }}
                            </td>
                            <td class="px-6 py-4">
                                <span :class="statusClass(rev.status)" class="px-2 py-0.5 rounded text-xs font-medium capitalize">
                                    {{ rev.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-1">
                                <button
                                    v-if="rev.status !== 'approved'"
                                    @click="updateStatus(rev.id, 'approved')"
                                    class="px-2.5 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded text-xs font-medium transition-colors"
                                >
                                    Approve
                                </button>
                                <button
                                    v-if="rev.status !== 'rejected'"
                                    @click="updateStatus(rev.id, 'rejected')"
                                    class="px-2.5 py-1 bg-red-50 hover:bg-red-100 text-red-700 rounded text-xs font-medium transition-colors"
                                >
                                    Reject
                                </button>
                                <button
                                    @click="deleteReview(rev.id)"
                                    class="p-1 hover:bg-neutral-100 text-neutral-400 hover:text-red-600 rounded transition-colors"
                                    title="Delete"
                                >
                                    <Trash2 class="w-3.5 h-3.5" />
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="pagination.last_page > 1" class="p-4 border-t border-neutral-100 flex items-center justify-between text-xs text-neutral-500">
                <span>Page {{ pagination.current_page }} of {{ pagination.last_page }}</span>
                <div class="flex space-x-2">
                    <button
                        :disabled="pagination.current_page <= 1"
                        @click="fetchReviews(pagination.current_page - 1)"
                        class="px-3 py-1 border border-neutral-200 rounded hover:bg-warm-ivory disabled:opacity-50"
                    >
                        Previous
                    </button>
                    <button
                        :disabled="pagination.current_page >= pagination.last_page"
                        @click="fetchReviews(pagination.current_page + 1)"
                        class="px-3 py-1 border border-neutral-200 rounded hover:bg-warm-ivory disabled:opacity-50"
                    >
                        Next
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import adminService from '@/services/adminService';
import { useToastStore } from '@/stores/toastStore';
import { Star, Trash2, Loader2 } from '@lucide/vue';

const toast = useToastStore();
const reviews = ref([]);
const loading = ref(true);
const filterStatus = ref('all');
const pagination = ref({ current_page: 1, last_page: 1 });

async function fetchReviews(page = 1) {
    loading.value = true;
    try {
        const params = { page };
        if (filterStatus.value !== 'all') {
            params.status = filterStatus.value;
        }
        const res = await adminService.getReviews(params);
        reviews.value = res.data.data.data;
        pagination.value = {
            current_page: res.data.data.current_page,
            last_page: res.data.data.last_page,
        };
    } catch (err) {
        toast.error('Failed to load reviews');
    } finally {
        loading.value = false;
    }
}

async function updateStatus(id, status) {
    try {
        await adminService.updateReviewStatus(id, status);
        toast.success(`Review ${status}`);
        await fetchReviews(pagination.value.current_page);
    } catch (err) {
        toast.error('Failed to update review status');
    }
}

async function deleteReview(id) {
    if (!confirm('Are you sure you want to delete this review?')) return;
    try {
        await adminService.deleteReview(id);
        toast.success('Review deleted');
        await fetchReviews(pagination.value.current_page);
    } catch (err) {
        toast.error('Failed to delete review');
    }
}

function formatDate(iso) {
    if (!iso) return '';
    return new Date(iso).toLocaleDateString('en-IN', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}

function statusClass(st) {
    switch (st) {
        case 'approved':
            return 'bg-emerald-50 text-emerald-700';
        case 'rejected':
            return 'bg-red-50 text-red-700';
        default:
            return 'bg-amber-50 text-amber-700';
    }
}

onMounted(() => {
    fetchReviews();
});
</script>
