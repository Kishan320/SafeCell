<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323]">Review Moderation</h1>
                <p class="text-sm text-[#726161] mt-1">Approve or reject customer product ratings and testimonials</p>
            </div>

            <!-- Status Tabs -->
            <div class="flex flex-wrap items-center gap-2">
                <button
                    v-for="st in ['all', 'pending', 'approved', 'rejected']"
                    :key="st"
                    @click="filterStatus = st; fetchReviews(1)"
                    :class="filterStatus === st ? 'bg-[#292323] text-white border-[#292323]' : 'bg-white text-[#726161] border-[#E6D6D3] hover:border-[#C77D87] hover:text-[#B26772]'"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-medium capitalize border transition-colors cursor-pointer"
                >
                    {{ st }}
                </button>
            </div>
        </div>

        <!-- Reviews Table Card -->
        <div class="bg-white rounded-xl border border-[#F0E4E2] overflow-hidden">
            <div v-if="loading" class="p-6 space-y-4">
                <div class="skeleton-wave h-10 rounded-lg bg-[#F9F2F0]"></div>
                <div class="divide-y divide-[#F6ECEA]">
                    <div v-for="n in 6" :key="n" class="flex items-center gap-4 py-4">
                        <div class="skeleton-wave h-10 w-10 rounded-lg bg-[#F9F2F0] shrink-0"></div>
                        <div class="flex-1 space-y-2">
                            <div class="skeleton-wave h-3 rounded bg-[#F9F2F0] w-44"></div>
                            <div class="skeleton-wave h-2 rounded bg-[#F9F2F0] w-32"></div>
                        </div>
                        <div class="space-y-2 w-56 hidden md:block">
                            <div class="skeleton-wave h-3 rounded bg-[#F9F2F0] w-24"></div>
                            <div class="skeleton-wave h-2 rounded bg-[#F9F2F0] w-full"></div>
                        </div>
                        <div class="skeleton-wave h-3 rounded bg-[#F9F2F0] w-20 hidden md:block"></div>
                        <div class="skeleton-wave h-5 w-20 rounded-full bg-[#F9F2F0]"></div>
                        <div class="flex gap-1">
                            <div class="skeleton-wave h-6 w-16 rounded-lg bg-[#F9F2F0]"></div>
                            <div class="skeleton-wave h-6 w-14 rounded-lg bg-[#F9F2F0]"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else-if="reviews.length === 0" class="rounded-xl border border-dashed border-[#E6D6D3] bg-white py-14 px-6 text-center">
                <div class="w-12 h-12 mx-auto rounded-full bg-[#F9F2F0] flex items-center justify-center text-[#C77D87]">
                    <MessageSquareHeart class="w-6 h-6" />
                </div>
                <h3 class="font-serif text-lg font-semibold text-[#292323] mt-4">No reviews found</h3>
                <p class="text-sm text-[#726161] mt-1">Nothing matches the selected status right now.</p>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm text-[#292323]">
                    <thead class="bg-[#FDF9F8] text-[11px] font-medium tracking-wide uppercase text-[#726161] border-b border-[#F0E4E2]">
                        <tr>
                            <th class="px-6 py-3.5 font-medium">Product</th>
                            <th class="px-6 py-3.5 font-medium">Customer</th>
                            <th class="px-6 py-3.5 font-medium">Rating & Review</th>
                            <th class="px-6 py-3.5 font-medium">Date</th>
                            <th class="px-6 py-3.5 font-medium">Status</th>
                            <th class="px-6 py-3.5 font-medium text-right">Moderation</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F6ECEA]">
                        <tr v-for="rev in reviews" :key="rev.id" class="hover:bg-[#FDF9F8] transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-[#F9F2F0] border border-[#F0E4E2] overflow-hidden shrink-0">
                                        <img v-if="rev.product?.thumbnail" :src="rev.product.thumbnail" class="w-full h-full object-cover" />
                                        <span v-else class="text-sm p-1">🧴</span>
                                    </div>
                                    <p class="font-medium text-[#292323] text-sm line-clamp-1 max-w-[180px]">
                                        {{ rev.product ? rev.product.name : 'Product #' + rev.product_id }}
                                    </p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-[#292323] text-sm">{{ rev.user ? rev.user.name : 'Customer' }}</p>
                                <p class="text-xs text-[#9A8989]">{{ rev.user ? rev.user.email : '' }}</p>
                            </td>
                            <td class="px-6 py-4 max-w-xs">
                                <div class="flex items-center gap-1 mb-1">
                                    <Star
                                        v-for="s in 5"
                                        :key="s"
                                        :class="s <= rev.rating ? 'fill-[#C77D87] text-[#C77D87]' : 'text-[#E4D3CF]'"
                                        class="w-3.5 h-3.5"
                                    />
                                    <span class="text-xs font-semibold tabular-nums text-[#292323] ml-1">{{ rev.rating }}</span>
                                </div>
                                <p v-if="rev.title" class="font-medium text-[#292323] text-sm">{{ rev.title }}</p>
                                <p class="text-xs text-[#726161] line-clamp-2 mt-0.5">{{ rev.comment }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs text-[#726161] tabular-nums whitespace-nowrap">
                                {{ formatDate(rev.created_at) }}
                            </td>
                            <td class="px-6 py-4">
                                <span :class="statusClass(rev.status)" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium capitalize">
                                    {{ rev.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button
                                        v-if="rev.status !== 'approved'"
                                        @click="updateStatus(rev.id, 'approved')"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-[#26966F] text-white text-xs font-medium transition-colors cursor-pointer hover:bg-[#1F7D5B]"
                                    >
                                        <Check class="w-3.5 h-3.5" />
                                        Approve
                                    </button>
                                    <button
                                        v-if="rev.status !== 'rejected'"
                                        @click="updateStatus(rev.id, 'rejected')"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-[#DC5656] text-white text-xs font-medium transition-colors cursor-pointer hover:bg-[#C24545]"
                                    >
                                        <X class="w-3.5 h-3.5" />
                                        Reject
                                    </button>
                                    <button
                                        @click="deleteReview(rev.id)"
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

            <!-- Pagination -->
            <div v-if="pagination.last_page > 1" class="p-4 border-t border-[#F0E4E2] flex items-center justify-between text-xs text-[#726161]">
                <span>Page {{ pagination.current_page }} of {{ pagination.last_page }}</span>
                <div class="flex gap-2">
                    <button
                        :disabled="pagination.current_page <= 1"
                        @click="fetchReviews(pagination.current_page - 1)"
                        class="px-3 py-1.5 rounded-lg border border-[#E4D3CF] bg-white text-xs font-medium text-[#292323] hover:border-[#C77D87] hover:text-[#B26772] transition-colors disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                    >
                        Previous
                    </button>
                    <button
                        :disabled="pagination.current_page >= pagination.last_page"
                        @click="fetchReviews(pagination.current_page + 1)"
                        class="px-3 py-1.5 rounded-lg border border-[#E4D3CF] bg-white text-xs font-medium text-[#292323] hover:border-[#C77D87] hover:text-[#B26772] transition-colors disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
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
import { Star, Trash2, Loader2, Check, X, MessageSquareHeart } from 'lucide-vue-next';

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
        reviews.value = res.data.data;
        pagination.value = {
            current_page: res.data.current_page,
            last_page: res.data.last_page,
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
            return 'bg-[#EAF6F1] text-[#26966F]';
        case 'rejected':
            return 'bg-[#FCEEEE] text-[#DC5656]';
        default:
            return 'bg-[#FBF3E4] text-[#C98722]';
    }
}

onMounted(() => {
    fetchReviews();
});
</script>
