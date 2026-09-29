<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-serif text-2xl font-bold text-charcoal">Inventory Management</h1>
                <p class="text-sm text-neutral-500">Track real-time warehouse stock and re-order thresholds</p>
            </div>
            <div class="flex items-center space-x-3">
                <button
                    @click="onlyLowStock = !onlyLowStock; fetchInventory(1)"
                    :class="onlyLowStock ? 'bg-amber-600 text-white' : 'bg-white text-neutral-700 border border-neutral-300 hover:bg-warm-ivory'"
                    class="px-4 py-2 rounded-lg text-xs font-semibold uppercase tracking-wider flex items-center space-x-2 transition-colors shadow-sm"
                >
                    <AlertTriangle class="w-3.5 h-3.5" />
                    <span>{{ onlyLowStock ? 'Showing Low Stock' : 'Filter Low Stock' }}</span>
                </button>
            </div>
        </div>

        <!-- Inventory Table Card -->
        <div class="bg-white rounded-xl shadow-sm border border-neutral-100 overflow-hidden">
            <div v-if="loading" class="p-12 text-center">
                <Loader2 class="w-8 h-8 animate-spin text-charcoal mx-auto mb-2" />
                <p class="text-sm text-neutral-500">Loading inventory data...</p>
            </div>

            <div v-else-if="inventories.length === 0" class="p-12 text-center text-neutral-500">
                No inventory records found.
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm text-neutral-600">
                    <thead class="bg-warm-ivory text-xs uppercase text-neutral-500 font-semibold tracking-wider border-b border-neutral-200">
                        <tr>
                            <th class="px-6 py-4">Product / SKU</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Current Stock</th>
                            <th class="px-6 py-4">Alert Threshold</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        <tr v-for="item in inventories" :key="item.id" class="hover:bg-cream/40 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-medium text-charcoal">{{ item.product ? item.product.name : 'Unknown' }}</div>
                                <div class="text-xs font-mono text-neutral-400">SKU: {{ item.sku }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                {{ item.product && item.product.category ? item.product.category.name : '—' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-charcoal text-base">{{ item.current_stock }}</span>
                                <span class="text-xs text-neutral-400 ml-1">units</span>
                            </td>
                            <td class="px-6 py-4 text-xs font-mono text-neutral-500">
                                {{ item.low_stock_threshold }} units
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    :class="item.current_stock <= 0 ? 'bg-red-50 text-red-700' : (item.current_stock <= item.low_stock_threshold ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700')"
                                    class="px-2 py-0.5 rounded text-xs font-medium"
                                >
                                    {{ item.current_stock <= 0 ? 'Out of Stock' : (item.current_stock <= item.low_stock_threshold ? 'Low Stock' : 'In Stock') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button
                                    @click="openAdjustModal(item)"
                                    class="inline-flex items-center space-x-1 px-3 py-1 bg-warm-ivory hover:bg-neutral-200 text-charcoal rounded text-xs font-medium transition-colors"
                                >
                                    <Sliders class="w-3.5 h-3.5" />
                                    <span>Adjust</span>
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
                        @click="fetchInventory(pagination.current_page - 1)"
                        class="px-3 py-1 border border-neutral-200 rounded hover:bg-warm-ivory disabled:opacity-50"
                    >
                        Previous
                    </button>
                    <button
                        :disabled="pagination.current_page >= pagination.last_page"
                        @click="fetchInventory(pagination.current_page + 1)"
                        class="px-3 py-1 border border-neutral-200 rounded hover:bg-warm-ivory disabled:opacity-50"
                    >
                        Next
                    </button>
                </div>
            </div>
        </div>

        <!-- Stock Adjustment Modal -->
        <div v-if="adjustingItem" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-charcoal/50 backdrop-blur-sm">
            <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl overflow-hidden border border-neutral-100 animate-fadeIn">
                <div class="p-6 border-b border-neutral-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-serif text-lg font-bold text-charcoal">Adjust Stock</h3>
                        <p class="text-xs text-neutral-500 mt-0.5">{{ adjustingItem.product?.name }}</p>
                    </div>
                    <button @click="adjustingItem = null" class="text-neutral-400 hover:text-charcoal p-1">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <form @submit.prevent="saveAdjustment" class="p-6 space-y-4">
                    <div class="bg-warm-ivory p-3 rounded-lg flex justify-between text-xs font-medium text-neutral-700">
                        <span>Current Available:</span>
                        <span class="font-bold text-charcoal">{{ adjustingItem.current_stock }} units</span>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-neutral-700 mb-1">Adjustment Type</label>
                        <select
                            v-model="adjustForm.type"
                            class="w-full px-3 py-2 text-sm border border-neutral-300 rounded-lg focus:ring-1 focus:ring-charcoal outline-none bg-white"
                        >
                            <option value="stock_in">Stock In (+) - New Shipment Received</option>
                            <option value="stock_out">Stock Out (-) - Waste / Damage</option>
                            <option value="adjustment">Manual Count Adjustment</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-neutral-700 mb-1">
                            {{ adjustForm.type === 'adjustment' ? 'New Total Stock' : 'Quantity Units' }} *
                        </label>
                        <input
                            v-model.number="adjustForm.quantity"
                            type="number"
                            required
                            min="1"
                            placeholder="e.g. 50"
                            class="w-full px-3 py-2 text-sm border border-neutral-300 rounded-lg focus:ring-1 focus:ring-charcoal outline-none"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-neutral-700 mb-1">Reason / Notes</label>
                        <input
                            v-model="adjustForm.notes"
                            type="text"
                            placeholder="e.g. Batch #SF-2026 Restock"
                            class="w-full px-3 py-2 text-sm border border-neutral-300 rounded-lg focus:ring-1 focus:ring-charcoal outline-none"
                        />
                    </div>

                    <div class="pt-4 border-t border-neutral-100 flex items-center justify-end space-x-3">
                        <button
                            type="button"
                            @click="adjustingItem = null"
                            class="px-4 py-2 text-sm text-neutral-600 hover:text-charcoal font-medium"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="savingAdjust"
                            class="px-5 py-2 bg-charcoal hover:bg-neutral-800 text-white rounded-lg text-sm font-medium transition-colors flex items-center space-x-2 disabled:opacity-50"
                        >
                            <Loader2 v-if="savingAdjust" class="w-4 h-4 animate-spin" />
                            <span>Apply Adjustment</span>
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
import { AlertTriangle, Sliders, X, Loader2 } from '@lucide/vue';

const toast = useToastStore();
const inventories = ref([]);
const loading = ref(true);
const onlyLowStock = ref(false);
const pagination = ref({ current_page: 1, last_page: 1 });

const adjustingItem = ref(null);
const savingAdjust = ref(false);
const adjustForm = ref({
    type: 'stock_in',
    quantity: 10,
    notes: '',
});

async function fetchInventory(page = 1) {
    loading.value = true;
    try {
        const params = { page };
        if (onlyLowStock.value) {
            params.low_stock = 1;
        }
        const res = await adminService.getInventory(params);
        inventories.value = res.data.data.data;
        pagination.value = {
            current_page: res.data.data.current_page,
            last_page: res.data.data.last_page,
        };
    } catch (err) {
        toast.error('Failed to load inventory');
    } finally {
        loading.value = false;
    }
}

function openAdjustModal(item) {
    adjustingItem.value = item;
    adjustForm.value = {
        type: 'stock_in',
        quantity: 10,
        notes: '',
    };
}

async function saveAdjustment() {
    if (!adjustingItem.value) return;
    savingAdjust.value = true;
    try {
        let payload = { ...adjustForm.value };
        if (payload.type === 'adjustment') {
            // For adjustment, compute diff
            payload.quantity = payload.quantity - adjustingItem.value.current_stock;
        }
        await adminService.updateStock(adjustingItem.value.id, payload);
        toast.success('Stock updated successfully');
        adjustingItem.value = null;
        await fetchInventory(pagination.value.current_page);
    } catch (err) {
        toast.error(err.response?.data?.message || 'Error updating stock');
    } finally {
        savingAdjust.value = false;
    }
}

onMounted(() => {
    fetchInventory();
});
</script>
