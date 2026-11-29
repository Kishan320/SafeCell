<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Customer Orders</h1>
                <p class="text-sm text-muted-foreground">Track shipments, manage statuses, and inspect fulfillment</p>
            </div>
        </div>

        <!-- Filters & Search -->
        <div class="bg-card p-4 rounded-xl border border-border shadow-sm flex flex-col md:flex-row gap-4 items-center justify-between">
            <div class="flex items-center space-x-2 overflow-x-auto w-full md:w-auto pb-2 md:pb-0">
                <button
                    v-for="st in ['all', 'pending', 'processing', 'shipped', 'delivered', 'cancelled']"
                    :key="st"
                    @click="filterStatus = st; fetchOrders(1)"
                    :class="filterStatus === st ? 'bg-primary text-primary-foreground' : 'bg-muted text-muted-foreground hover:bg-muted'"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium uppercase tracking-wider capitalize whitespace-nowrap transition-colors"
                >
                    {{ st }}
                </button>
            </div>

            <div class="w-full md:w-72 relative">
                <Search class="w-4 h-4 text-muted-foreground absolute left-3 top-1/2 -translate-y-1/2" />
                <input
                    v-model="searchQuery"
                    @input="debounceSearch"
                    type="text"
                    placeholder="Search by order # or user..."
                    class="w-full pl-9 pr-3 py-1.5 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                />
            </div>
        </div>

        <!-- Orders Table Card -->
        <div class="bg-card rounded-xl shadow-sm border border-border overflow-hidden">
            <div v-if="loading" class="p-12 text-center">
                <Loader2 class="w-8 h-8 animate-spin text-primary mx-auto mb-2" />
                <p class="text-sm text-muted-foreground">Loading orders...</p>
            </div>

            <div v-else-if="orders.length === 0" class="p-12 text-center text-muted-foreground">
                No orders match your filter criteria.
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm text-foreground">
                    <thead class="bg-muted text-xs uppercase text-muted-foreground font-semibold tracking-wider border-b border-border">
                        <tr>
                            <th class="px-6 py-4">Order #</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Items</th>
                            <th class="px-6 py-4">Total</th>
                            <th class="px-6 py-4">Payment</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <tr v-for="order in orders" :key="order.id" class="hover:bg-muted transition-colors">
                            <td class="px-6 py-4 font-mono font-medium text-foreground">
                                {{ order.order_number }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-foreground">{{ order.user ? order.user.name : 'Guest User' }}</div>
                                <div class="text-xs text-muted-foreground">{{ order.user ? order.user.email : '' }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs text-muted-foreground whitespace-nowrap">
                                {{ formatDate(order.created_at) }}
                            </td>
                            <td class="px-6 py-4 text-xs">
                                {{ order.items ? order.items.length : 0 }} items
                            </td>
                            <td class="px-6 py-4 font-medium text-foreground">
                                ₹{{ Number(order.total_amount).toFixed(2) }}
                            </td>
                            <td class="px-6 py-4">
                                <span :class="paymentClass(order.payment_status)" class="px-2 py-0.5 rounded-full text-xs font-semibold capitalize">
                                    {{ order.payment_status }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span :class="statusClass(order.order_status)" class="px-2 py-0.5 rounded-full text-xs font-semibold capitalize">
                                    {{ order.order_status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button
                                    @click="viewOrder(order.id)"
                                    class="inline-flex items-center space-x-1 px-3 py-1 bg-muted hover:bg-muted text-foreground rounded-lg text-xs font-medium transition-colors"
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
            <div v-if="pagination.last_page > 1" class="p-4 border-t border-border flex items-center justify-between text-xs text-muted-foreground">
                <span>Page {{ pagination.current_page }} of {{ pagination.last_page }}</span>
                <div class="flex space-x-2">
                    <button
                        :disabled="pagination.current_page <= 1"
                        @click="fetchOrders(pagination.current_page - 1)"
                        class="px-3 py-1 border border-border rounded-lg hover:bg-muted disabled:opacity-50"
                    >
                        Previous
                    </button>
                    <button
                        :disabled="pagination.current_page >= pagination.last_page"
                        @click="fetchOrders(pagination.current_page + 1)"
                        class="px-3 py-1 border border-border rounded-lg hover:bg-muted disabled:opacity-50"
                    >
                        Next
                    </button>
                </div>
            </div>
        </div>

        <!-- Order Detail Modal -->
        <div v-if="selectedOrder" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
            <div class="bg-card rounded-xl max-w-3xl w-full max-h-[90vh] flex flex-col shadow-2xl overflow-hidden border border-border animate-fadeIn">
                <!-- Modal Header -->
                <div class="p-6 border-b border-border flex items-center justify-between shrink-0">
                    <div>
                        <div class="flex items-center space-x-3">
                            <h3 class="text-xl font-bold text-foreground">
                                Order #{{ selectedOrder.order_number }}
                            </h3>
                            <span :class="statusClass(selectedOrder.order_status)" class="px-2 py-0.5 rounded-full text-xs font-semibold capitalize">
                                {{ selectedOrder.order_status }}
                            </span>
                        </div>
                        <p class="text-xs text-muted-foreground mt-0.5">Placed on {{ formatDate(selectedOrder.created_at) }}</p>
                    </div>
                    <button @click="selectedOrder = null" class="text-muted-foreground hover:text-foreground p-1">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <!-- Modal Body (Scrollable) -->
                <div class="p-6 overflow-y-auto space-y-6 flex-1 text-sm">
                    <!-- Status Update Bar -->
                    <div class="bg-muted p-4 rounded-xl border border-border flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center space-x-3 w-full sm:w-auto">
                            <label class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">Update Status:</label>
                            <select
                                v-model="statusUpdateForm.order_status"
                                class="px-3 py-1.5 text-xs font-medium border border-border rounded-lg bg-card text-foreground outline-none focus:ring-2 focus:ring-primary/30"
                            >
                                <option value="pending">Pending</option>
                                <option value="processing">Processing</option>
                                <option value="shipped">Shipped</option>
                                <option value="delivered">Delivered</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="flex items-center space-x-3 w-full sm:w-auto justify-end">
                            <select
                                v-model="statusUpdateForm.payment_status"
                                class="px-3 py-1.5 text-xs font-medium border border-border rounded-lg bg-card text-foreground outline-none focus:ring-2 focus:ring-primary/30"
                            >
                                <option value="pending">Payment: Pending</option>
                                <option value="paid">Payment: Paid</option>
                                <option value="failed">Payment: Failed</option>
                                <option value="refunded">Payment: Refunded</option>
                            </select>
                            <button
                                @click="saveStatus"
                                :disabled="updatingStatus"
                                class="px-4 py-1.5 bg-primary hover:bg-primary/90 text-primary-foreground text-xs font-medium rounded-lg transition-colors flex items-center space-x-1"
                            >
                                <Loader2 v-if="updatingStatus" class="w-3.5 h-3.5 animate-spin" />
                                <span>Save</span>
                            </button>
                        </div>
                    </div>

                    <!-- Customer & Shipping Addresses -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 rounded-xl border border-border">
                            <h4 class="text-xs font-semibold uppercase tracking-wider text-muted-foreground mb-2">Customer Info</h4>
                            <p class="font-medium text-foreground">{{ selectedOrder.user ? selectedOrder.user.name : 'Guest' }}</p>
                            <p class="text-xs text-muted-foreground">{{ selectedOrder.user ? selectedOrder.user.email : '' }}</p>
                            <p class="text-xs text-muted-foreground">{{ selectedOrder.user ? selectedOrder.user.phone : '' }}</p>
                        </div>
                        <div class="p-4 rounded-xl border border-border">
                            <h4 class="text-xs font-semibold uppercase tracking-wider text-muted-foreground mb-2">Shipping Address</h4>
                            <div v-if="shippingAddress">
                                <p class="font-medium text-foreground">{{ shippingAddress.name }} ({{ shippingAddress.phone }})</p>
                                <p class="text-xs text-foreground">{{ shippingAddress.address_line1 }}</p>
                                <p v-if="shippingAddress.address_line2" class="text-xs text-foreground">{{ shippingAddress.address_line2 }}</p>
                                <p class="text-xs text-foreground">{{ shippingAddress.city }}, {{ shippingAddress.state }} - {{ shippingAddress.postal_code }}</p>
                            </div>
                            <p v-else class="text-xs text-muted-foreground">No address recorded</p>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div>
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-muted-foreground mb-3">Line Items</h4>
                        <div class="border border-border rounded-xl overflow-hidden divide-y divide-border">
                            <div v-for="item in selectedOrder.items" :key="item.id" class="p-3 flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 rounded-lg bg-muted border border-border overflow-hidden shrink-0">
                                        <img v-if="item.product && item.product.thumbnail" :src="item.product.thumbnail" class="w-full h-full object-cover" />
                                        <span v-else class="text-xs p-1">🧴</span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-foreground text-xs">{{ item.product_name }}</p>
                                        <p class="text-[11px] text-muted-foreground">Qty: {{ item.quantity }} × ₹{{ Number(item.unit_price).toFixed(2) }}</p>
                                    </div>
                                </div>
                                <span class="font-medium text-foreground text-xs">
                                    ₹{{ Number(item.subtotal).toFixed(2) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Financial Summary -->
                    <div class="bg-muted/60 p-4 rounded-xl border border-border space-y-1.5 text-xs text-foreground">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span>₹{{ Number(selectedOrder.subtotal).toFixed(2) }}</span>
                        </div>
                        <div v-if="Number(selectedOrder.discount_amount) > 0" class="flex justify-between text-positive">
                            <span>Discount ({{ selectedOrder.coupon_code || 'Promo' }})</span>
                            <span>-₹{{ Number(selectedOrder.discount_amount).toFixed(2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Shipping</span>
                            <span>₹{{ Number(selectedOrder.shipping_amount).toFixed(2) }}</span>
                        </div>
                        <div class="flex justify-between font-bold text-sm text-foreground pt-2 border-t border-border">
                            <span>Total Amount</span>
                            <span>₹{{ Number(selectedOrder.total_amount).toFixed(2) }}</span>
                        </div>
                    </div>

                    <!-- Status History Timeline -->
                    <div v-if="selectedOrder.status_histories && selectedOrder.status_histories.length > 0">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-muted-foreground mb-3">Status Timeline</h4>
                        <div class="space-y-3">
                            <div v-for="hist in selectedOrder.status_histories" :key="hist.id" class="flex items-start space-x-3 text-xs">
                                <div class="w-2 h-2 rounded-full bg-primary mt-1.5 shrink-0"></div>
                                <div>
                                    <span class="font-semibold uppercase tracking-wider capitalize text-foreground">{{ hist.status }}</span>
                                    <span class="text-muted-foreground ml-2">{{ formatDate(hist.created_at) }}</span>
                                    <p class="text-muted-foreground mt-0.5">{{ hist.comment }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="p-4 border-t border-border flex justify-end shrink-0">
                    <button
                        @click="selectedOrder = null"
                        class="px-5 py-2 bg-muted hover:bg-muted text-foreground text-xs font-medium rounded-lg transition-colors"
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
import { Search, Eye, X, Loader2 } from '@lucide/vue';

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
        orders.value = res.data.data.data;
        pagination.value = {
            current_page: res.data.data.current_page,
            last_page: res.data.data.last_page,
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
        selectedOrder.value = res.data.data;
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
            return 'bg-positive-bg text-positive';
        case 'shipped':
            return 'bg-info-bg text-info';
        case 'processing':
            return 'bg-warning-bg text-warning';
        case 'cancelled':
            return 'bg-danger-bg text-danger';
        default:
            return 'bg-muted text-muted-foreground';
    }
}

function paymentClass(st) {
    switch (st) {
        case 'paid':
            return 'bg-positive-bg text-positive';
        case 'failed':
            return 'bg-danger-bg text-danger';
        case 'refunded':
            return 'bg-violet-bg text-violet';
        default:
            return 'bg-warning-bg text-warning';
    }
}

onMounted(() => {
    fetchOrders();
});
</script>
