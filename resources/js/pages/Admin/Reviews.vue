<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Review Moderation</h1>
                <p class="text-sm text-muted-foreground">Approve or reject customer product ratings and testimonials</p>
            </div>

            <!-- Status Tabs -->
            <div class="flex items-center space-x-2">
                <button
                    v-for="st in ['all', 'pending', 'approved', 'rejected']"
                    :key="st"
                    @click="filterStatus = st; fetchReviews(1)"
                    :class="filterStatus === st ? 'bg-primary text-primary-foreground' : 'bg-card text-muted-foreground border border-border hover:bg-muted'"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium uppercase tracking-wider capitalize transition-colors"
                >
                    {{ st }}
                </button>
            </div>
        </div>

        <!-- Reviews Table Card -->
        <div class="bg-card rounded-xl shadow-sm border border-border overflow-hidden">
            <div v-if="loading" class="p-12 text-center">
                <Loader2 class="w-8 h-8 animate-spin text-primary mx-auto mb-2" />
                <p class="text-sm text-muted-foreground">Loading reviews...</p>
            </div>

            <div v-else-if="reviews.length === 0" class="p-12 text-center text-muted-foreground">
                No reviews found for the selected status.
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm text-foreground">
                    <thead class="bg-muted text-xs uppercase text-muted-foreground font-semibold tracking-wider border-b border-border">
                        <tr>
                            <th class="px-6 py-4">Product</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Rating & Review</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Moderation</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <tr v-for="rev in reviews" :key="rev.id" class="hover:bg-muted transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-lg bg-muted border border-border overflow-hidden shrink-0">
                                        <img v-if="rev.product?.thumbnail" :src="rev.product.thumbnail" class="w-full h-full object-cover" />
                                        <span v-else class="text-sm p-1">🧴</span>
                                    </div>
                                    <p class="font-medium text-foreground text-xs line-clamp-1 max-w-[180px]">
                                        {{ rev.product ? rev.product.name : 'Product #' + rev.product_id }}
                                    </p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-foreground text-xs">{{ rev.user ? rev.user.name : 'Customer' }}</p>
                                <p class="text-[11px] text-muted-foreground">{{ rev.user ? rev.user.email : '' }}</p>
                            </td>
                            <td class="px-6 py-4 max-w-xs">
                                <div class="flex items-center space-x-1 text-warning mb-1">
                                    <Star
                                        v-for="s in 5"
                                        :key="s"
                                        :class="s <= rev.rating ? 'fill-warning text-warning' : 'text-border'"
                                        class="w-3.5 h-3.5"
                                    />
                                    <span class="text-xs font-bold text-foreground ml-1">{{ rev.rating }}</span>
                                </div>
                                <p v-if="rev.title" class="font-medium text-foreground text-xs">{{ rev.title }}</p>
                                <p class="text-xs text-foreground line-clamp-2">{{ rev.comment }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs text-muted-foreground whitespace-nowrap">
                                {{ formatDate(rev.created_at) }}
                            </td>
                            <td class="px-6 py-4">
                                <span :class="statusClass(rev.status)" class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize">
                                    {{ rev.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-1">
                                <button
                                    v-if="rev.status !== 'approved'"
                                    @click="updateStatus(rev.id, 'approved')"
                                    class="px-2.5 py-1 bg-positive-bg hover:bg-positive-bg text-positive rounded-lg text-xs font-semibold transition-colors"
                                >
                                    Approve
                                </button>
                                <button
                                    v-if="rev.status !== 'rejected'"
                                    @click="updateStatus(rev.id, 'rejected')"
                                    class="px-2.5 py-1 bg-danger-bg hover:bg-danger-bg text-danger rounded-lg text-xs font-semibold transition-colors"
                                >
                                    Reject
                                </button>
                                <button
                                    @click="deleteReview(rev.id)"
                                    class="p-1 hover:bg-muted text-muted-foreground hover:text-danger rounded transition-colors"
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
            <div v-if="pagination.last_page > 1" class="p-4 border-t border-border flex items-center justify-between text-xs text-muted-foreground">
                <span>Page {{ pagination.current_page }} of {{ pagination.last_page }}</span>
                <div class="flex space-x-2">
                    <button
                        :disabled="pagination.current_page <= 1"
                        @click="fetchReviews(pagination.current_page - 1)"
                        class="px-3 py-1 border border-border rounded-lg hover:bg-muted disabled:opacity-50"
                    >
                        Previous
                    </button>
                    <button
                        :disabled="pagination.current_page >= pagination.last_page"
                        @click="fetchReviews(pagination.current_page + 1)"
                        class="px-3 py-1 border border-border rounded-lg hover:bg-muted disabled:opacity-50"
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
            return 'bg-positive-bg text-positive';
        case 'rejected':
            return 'bg-danger-bg text-danger';
        default:
            return 'bg-warning-bg text-warning';
    }
}

onMounted(() => {
    fetchReviews();
});
</script>
