<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] leading-tight">Customer Orders</h1>
                <p class="text-sm text-[#726161] mt-1">Track shipments, manage statuses, and inspect fulfillment</p>
            </div>
        </div>

        <!-- Filters & Search -->
        <div class="bg-white p-4 rounded-xl border border-[#F0E4E2] flex flex-col md:flex-row gap-4 md:items-center justify-between">
            <div class="flex items-center gap-2 overflow-x-auto w-full md:w-auto pb-2 md:pb-0">
                <button
                    v-for="st in ['all', 'pending', 'processing', 'shipped', 'delivered', 'cancelled']"
                    :key="st"
                    type="button"
                    @click="filterStatus = st; fetchOrders(1)"
                    :class="filterStatus === st ? 'bg-[#292323] text-white border-[#292323]' : 'bg-white text-[#5C4E4E] border-[#E6D6D3] hover:border-[#C77D87] hover:text-[#B26772]'"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-medium capitalize border whitespace-nowrap transition-colors cursor-pointer"
                >
                    {{ st }}
                </button>
            </div>

            <div class="w-full md:w-72 relative shrink-0">
                <Search class="w-4 h-4 text-[#8B7B7B] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input
                    v-model="searchQuery"
                    @input="debounceSearch"
                    type="text"
                    placeholder="Search by order # or user..."
                    class="w-full pl-9 pr-3 py-2 text-sm rounded-lg border border-[#E6D6D3] bg-[#FFFDFC] text-[#292323] placeholder-[#9A8989] focus:outline-none focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 transition"
                />
            </div>
        </div>

        <!-- Orders Table Card -->
        <div class="bg-white rounded-xl border border-[#F0E4E2] overflow-hidden">
            <div v-if="loading" class="p-6 space-y-4">
                <div class="skeleton-wave h-10 rounded-lg bg-[#F5E8E6]"></div>
                <div class="divide-y divide-[#F6ECEA]">
                    <div v-for="n in 6" :key="n" class="flex items-center gap-4 py-4">
                        <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-24"></div>
                        <div class="flex-1 space-y-2">
                            <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-40"></div>
                            <div class="skeleton-wave h-2 rounded bg-[#F5E8E6] w-28"></div>
                        </div>
                        <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-20 hidden md:block"></div>
                        <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-16 hidden md:block"></div>
                        <div class="skeleton-wave h-5 w-20 rounded-full bg-[#F5E8E6]"></div>
                        <div class="skeleton-wave h-5 w-24 rounded-full bg-[#F5E8E6]"></div>
                        <div class="skeleton-wave h-7 w-20 rounded-lg bg-[#F5E8E6]"></div>
                    </div>
                </div>
            </div>

            <div v-else-if="orders.length === 0" class="p-6">
                <div class="flex flex-col items-center justify-center text-center py-14 px-6 rounded-xl border border-dashed border-[#E6D6D3] bg-white">
                    <div class="w-12 h-12 rounded-full bg-[#F9F2F0] flex items-center justify-center text-[#C77D87] mb-4">
                        <PackageOpen class="w-6 h-6" />
                    </div>
                    <h3 class="font-serif text-2xl font-semibold text-[#292323]">No orders found</h3>
                    <p class="text-sm text-[#726161] max-w-md mt-2 leading-relaxed">No orders match your filter criteria.</p>
                </div>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm text-[#292323]">
                    <thead>
                        <tr class="border-b border-[#F0E4E2] bg-[#FDF9F8]">
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Order #</th>
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Customer</th>
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Date</th>
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Items</th>
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Total</th>
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Payment</th>
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Status</th>
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] text-right whitespace-nowrap">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F6ECEA]">
                        <tr v-for="order in orders" :key="order.id" class="hover:bg-[#FDF9F8] transition-colors">
                            <td class="px-6 py-3.5 font-mono text-xs font-semibold text-[#292323]">
                                {{ order.order_number }}
                            </td>
                            <td class="px-6 py-3.5">
                                <div class="font-medium text-[#292323]">{{ order.user ? order.user.name : 'Guest User' }}</div>
                                <div class="text-xs text-[#726161]">{{ order.user ? order.user.email : '' }}</div>
                            </td>
                            <td class="px-6 py-3.5 text-xs text-[#726161] tabular-nums whitespace-nowrap">
                                {{ formatDate(order.created_at) }}
                            </td>
                            <td class="px-6 py-3.5 tabular-nums">
                                {{ order.items ? order.items.length : 0 }} items
                            </td>
                            <td class="px-6 py-3.5 font-semibold text-[#292323] tabular-nums">
                                ₹{{ Number(order.total_amount).toFixed(2) }}
                            </td>
                            <td class="px-6 py-3.5">
                                <span :class="paymentClass(order.payment_status)" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium capitalize">
                                    {{ order.payment_status }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5">
                                <span :class="statusClass(order.order_status)" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium capitalize">
                                    {{ order.order_status }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <button
                                    type="button"
                                    @click="viewOrder(order.id)"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-[#E4D3CF] text-[#292323] rounded-lg text-xs font-medium hover:border-[#C77D87] hover:text-[#B26772] transition-colors cursor-pointer"
                                >
                                    <Eye class="w-3.5 h-3.5" />
                                    <span>Details</span>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="pagination.last_page > 1" class="px-4 py-4 border-t border-[#F0E4E2] flex flex-col sm:flex-row items-center justify-between gap-3">
                <span class="text-xs text-[#726161] tabular-nums">Page {{ pagination.current_page }} of {{ pagination.last_page }}</span>
                <div class="flex items-center gap-1.5">
                    <button
                        type="button"
                        :disabled="pagination.current_page <= 1"
                        @click="fetchOrders(pagination.current_page - 1)"
                        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg border border-[#E6D6D3] bg-white text-[#292323] hover:border-[#C77D87] disabled:opacity-40 disabled:cursor-not-allowed transition-colors cursor-pointer"
                    >
                        <ChevronLeft class="w-3.5 h-3.5" />
                        Previous
                    </button>
                    <button
                        type="button"
                        :disabled="pagination.current_page >= pagination.last_page"
                        @click="fetchOrders(pagination.current_page + 1)"
                        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg border border-[#E6D6D3] bg-white text-[#292323] hover:border-[#C77D87] disabled:opacity-40 disabled:cursor-not-allowed transition-colors cursor-pointer"
                    >
                        Next
                        <ChevronRight class="w-3.5 h-3.5" />
                    </button>
                </div>
            </div>
        </div>

        <!-- Order Detail Modal -->
        <div v-if="selectedOrder" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">
            <div class="fixed inset-0 bg-[#292323]/40 backdrop-blur-sm" @click="selectedOrder = null"></div>
            <div class="relative z-10 bg-white rounded-2xl max-w-3xl w-full max-h-[90vh] flex flex-col shadow-2xl overflow-hidden border border-[#F0E4E2] animate-fadeIn">
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-[#F0E4E2] flex items-start justify-between gap-4 shrink-0">
                    <div>
                        <div class="flex items-center gap-3">
                            <h3 class="font-serif text-2xl font-semibold text-[#292323] leading-tight">
                                Order #{{ selectedOrder.order_number }}
                            </h3>
                            <span :class="statusClass(selectedOrder.order_status)" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium capitalize">
                                {{ selectedOrder.order_status }}
                            </span>
                        </div>
                        <p class="text-xs text-[#726161] mt-1 tabular-nums">Placed on {{ formatDate(selectedOrder.created_at) }}</p>
                    </div>
                    <button
                        type="button"
                        aria-label="Close modal"
                        @click="selectedOrder = null"
                        class="p-2 -mr-2 rounded-lg text-[#726161] hover:text-[#292323] hover:bg-[#F9F2F0] transition-colors cursor-pointer"
                    >
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <!-- Modal Body (Scrollable) -->
                <div class="px-6 py-5 overflow-y-auto space-y-5 flex-1">
                    <!-- Status Update Bar -->
                    <div class="bg-[#FDF5F3] p-4 rounded-xl border border-[#E8BFC3] flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3 w-full sm:w-auto">
                            <label class="text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Update Status</label>
                            <select
                                v-model="statusUpdateForm.order_status"
                                class="px-3 py-1.5 text-xs font-medium border border-[#E6D6D3] rounded-lg bg-white text-[#292323] outline-none focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 transition cursor-pointer"
                            >
                                <option value="pending">Pending</option>
                                <option value="processing">Processing</option>
                                <option value="shipped">Shipped</option>
                                <option value="delivered">Delivered</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="flex items-center gap-2.5 w-full sm:w-auto justify-end">
                            <select
                                v-model="statusUpdateForm.payment_status"
                                class="px-3 py-1.5 text-xs font-medium border border-[#E6D6D3] rounded-lg bg-white text-[#292323] outline-none focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 transition cursor-pointer"
                            >
                                <option value="pending">Payment: Pending</option>
                                <option value="paid">Payment: Paid</option>
                                <option value="failed">Payment: Failed</option>
                                <option value="refunded">Payment: Refunded</option>
                            </select>
                            <button
                                type="button"
                                @click="saveStatus"
                                :disabled="updatingStatus"
                                class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-[#C77D87] hover:bg-[#B26772] text-white text-xs font-medium rounded-lg transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                <Loader2 v-if="updatingStatus" class="w-3.5 h-3.5 animate-spin" />
                                <span>Save</span>
                            </button>
                        </div>
                    </div>

                    <!-- Customer & Shipping Addresses -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 rounded-xl bg-[#FFF9F7] border border-[#F0E4E2] space-y-1">
                            <h4 class="text-[11px] font-medium tracking-wide uppercase text-[#726161] mb-2">Customer Info</h4>
                            <p class="font-semibold text-sm text-[#292323]">{{ selectedOrder.user ? selectedOrder.user.name : 'Guest' }}</p>
                            <p class="text-xs text-[#726161]">{{ selectedOrder.user ? selectedOrder.user.email : '' }}</p>
                            <p class="text-xs text-[#726161] tabular-nums">{{ selectedOrder.user ? selectedOrder.user.phone : '' }}</p>
                        </div>
                        <div class="p-4 rounded-xl bg-[#FFF9F7] border border-[#F0E4E2]">
                            <h4 class="text-[11px] font-medium tracking-wide uppercase text-[#726161] mb-2">Shipping Address</h4>
                            <div v-if="shippingAddress" class="text-xs space-y-0.5">
                                <p class="font-semibold text-[#292323]">{{ shippingAddress.name }} ({{ shippingAddress.phone }})</p>
                                <p class="text-[#3F3636]">{{ shippingAddress.address_line1 }}</p>
                                <p v-if="shippingAddress.address_line2" class="text-[#3F3636]">{{ shippingAddress.address_line2 }}</p>
                                <p class="text-[#3F3636]">{{ shippingAddress.city }}, {{ shippingAddress.state }} - {{ shippingAddress.postal_code }}</p>
                            </div>
                            <p v-else class="text-xs text-[#726161]">No address recorded</p>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div>
                        <h4 class="text-[11px] font-medium tracking-wide uppercase text-[#726161] mb-3">Line Items</h4>
                        <div class="border border-[#F0E4E2] rounded-xl overflow-hidden divide-y divide-[#F6ECEA]">
                            <div v-for="item in selectedOrder.items" :key="item.id" class="p-3 flex items-center justify-between gap-3 hover:bg-[#FDF9F8] transition-colors">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-11 h-11 rounded-lg bg-[#F9F2F0] border border-[#F0E4E2] overflow-hidden shrink-0 flex items-center justify-center">
                                        <img v-if="item.product && item.product.thumbnail" :src="item.product.thumbnail" class="w-full h-full object-cover" />
                                        <span v-else class="text-base p-1">🧴</span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-medium text-[#292323] text-sm truncate">{{ item.product_name }}</p>
                                        <p class="text-xs text-[#726161] tabular-nums">Qty: {{ item.quantity }} × ₹{{ Number(item.unit_price).toFixed(2) }}</p>
                                    </div>
                                </div>
                                <span class="font-semibold text-[#292323] text-sm tabular-nums shrink-0">
                                    ₹{{ Number(item.subtotal).toFixed(2) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Financial Summary -->
                    <div class="bg-[#FFF9F7] p-4 rounded-xl border border-[#F0E4E2] space-y-1.5 text-sm text-[#292323] tabular-nums">
                        <div class="flex justify-between">
                            <span class="text-[#726161]">Subtotal</span>
                            <span>₹{{ Number(selectedOrder.subtotal).toFixed(2) }}</span>
                        </div>
                        <div v-if="Number(selectedOrder.discount_amount) > 0" class="flex justify-between text-[#26966F]">
                            <span>Discount ({{ selectedOrder.coupon_code || 'Promo' }})</span>
                            <span>-₹{{ Number(selectedOrder.discount_amount).toFixed(2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#726161]">Shipping</span>
                            <span>₹{{ Number(selectedOrder.shipping_amount).toFixed(2) }}</span>
                        </div>
                        <div class="flex justify-between font-semibold text-base text-[#292323] pt-2 border-t border-[#F0E4E2]">
                            <span>Total Amount</span>
                            <span>₹{{ Number(selectedOrder.total_amount).toFixed(2) }}</span>
                        </div>
                    </div>

                    <!-- Status History Timeline -->
                    <div v-if="selectedOrder.status_histories && selectedOrder.status_histories.length > 0">
                        <h4 class="text-[11px] font-medium tracking-wide uppercase text-[#726161] mb-3">Status Timeline</h4>
                        <div class="space-y-3">
                            <div v-for="hist in selectedOrder.status_histories" :key="hist.id" class="flex items-start gap-3 text-sm">
                                <div class="w-2 h-2 rounded-full bg-[#C77D87] mt-1.5 shrink-0"></div>
                                <div>
                                    <span class="font-semibold capitalize text-[#292323]">{{ hist.status }}</span>
                                    <span class="text-[#726161] ml-2 text-xs tabular-nums">{{ formatDate(hist.created_at) }}</span>
                                    <p class="text-[#726161] mt-0.5 text-xs">{{ hist.comment }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 border-t border-[#F0E4E2] bg-[#FFF9F7] flex justify-end shrink-0">
                    <button
                        type="button"
                        @click="selectedOrder = null"
                        class="px-5 py-2.5 bg-white border border-[#E4D3CF] text-[#292323] text-sm font-medium rounded-lg hover:border-[#C77D87] hover:text-[#B26772] transition-colors cursor-pointer"
                    >
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import adminService from '@/services/adminService';
import { useToastStore } from '@/stores/toastStore';
import { ChevronLeft, ChevronRight, Eye, Loader2, PackageOpen, Search, X } from 'lucide-vue-next';

const toast = useToastStore();
const orders = ref([]);
const loading = ref(true);
const filterStatus = ref('all');
const searchQuery = ref('');
const pagination = ref({ current_page: 1, last_page: 1 });

const selectedOrder = ref(null);
const updatingStatus = ref(false);
const statusUpdateForm = ref({
    order_status: 'pending',
    payment_status: 'pending',
    comment: '',
});

let searchTimeout = null;
function debounceSearch() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        fetchOrders(1);
    }, 400);
}

async function fetchOrders(page = 1) {
    loading.value = true;
    try {
        const params = { page };
        if (filterStatus.value !== 'all') {
            params.status = filterStatus.value;
        }
        if (searchQuery.value.trim()) {
            params.search = searchQuery.value.trim();
        }

        const res = await adminService.getOrders(params);
        orders.value = res.data.data;
        pagination.value = {
            current_page: res.data.current_page,
            last_page: res.data.last_page,
        };
    } catch (err) {
        toast.error('Failed to load orders');
    } finally {
        loading.value = false;
    }
}

async function viewOrder(id) {
    try {
        const res = await adminService.getOrder(id);
        selectedOrder.value = res.data;
        statusUpdateForm.value = {
            order_status: selectedOrder.value.order_status,
            payment_status: selectedOrder.value.payment_status,
            comment: '',
        };
    } catch (err) {
        toast.error('Failed to load order details');
    }
}

const shippingAddress = computed(() => {
    if (!selectedOrder.value || !selectedOrder.value.addresses) return null;
    return selectedOrder.value.addresses.find(a => a.type === 'shipping') || selectedOrder.value.addresses[0];
});

async function saveStatus() {
    if (!selectedOrder.value) return;
    updatingStatus.value = true;
    try {
        await adminService.updateOrderStatus(selectedOrder.value.id, statusUpdateForm.value);
        toast.success('Order status updated');
        await viewOrder(selectedOrder.value.id);
        await fetchOrders(pagination.value.current_page);
    } catch (err) {
        toast.error(err.response?.data?.message || 'Error updating status');
    } finally {
        updatingStatus.value = false;
    }
}

function formatDate(iso) {
    if (!iso) return '';
    return new Date(iso).toLocaleDateString('en-IN', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}

function statusClass(st) {
    switch (st) {
        case 'delivered':
            return 'bg-[#EAF6F1] text-[#26966F]';
        case 'shipped':
            return 'bg-[#EEF5F8] text-[#4E7D96]';
        case 'processing':
            return 'bg-[#FBF3E4] text-[#C98722]';
        case 'cancelled':
            return 'bg-[#FCEEEE] text-[#DC5656]';
        default:
            return 'bg-[#F9F2F0] text-[#726161]';
    }
}

function paymentClass(st) {
    switch (st) {
        case 'paid':
            return 'bg-[#EAF6F1] text-[#26966F]';
        case 'failed':
            return 'bg-[#FCEEEE] text-[#DC5656]';
        case 'refunded':
            return 'bg-[#FDF5F3] text-[#AD626D]';
        default:
            return 'bg-[#FBF3E4] text-[#C98722]';
    }
}

onMounted(() => {
    fetchOrders();
});
</script>
