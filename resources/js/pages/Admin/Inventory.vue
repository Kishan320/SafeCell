<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323]">Inventory Management</h1>
                <p class="text-sm text-[#726161] mt-1">Track real-time warehouse stock and re-order thresholds</p>
            </div>
            <div class="flex items-center gap-3">
                <button
                    @click="onlyLowStock = !onlyLowStock; fetchInventory(1)"
                    :class="onlyLowStock ? 'bg-[#292323] text-white border-[#292323]' : 'bg-white text-[#726161] border-[#E6D6D3] hover:border-[#C77D87] hover:text-[#B26772]'"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-xs font-medium border transition-colors cursor-pointer"
                >
                    <AlertTriangle class="w-4 h-4" />
                    <span>{{ onlyLowStock ? 'Showing Low Stock' : 'Filter Low Stock' }}</span>
                </button>
            </div>
        </div>

        <!-- Inventory Table Card -->
        <div class="bg-white rounded-xl border border-[#F0E4E2] overflow-hidden">
            <div v-if="loading" class="p-6 space-y-4">
                <div class="skeleton-wave h-10 rounded-lg bg-[#F9F2F0]"></div>
                <div class="divide-y divide-[#F6ECEA]">
                    <div v-for="n in 6" :key="n" class="flex items-center gap-4 py-4">
                        <div class="flex-1 space-y-2">
                            <div class="skeleton-wave h-3 rounded bg-[#F9F2F0] w-48"></div>
                            <div class="skeleton-wave h-2 rounded bg-[#F9F2F0] w-32"></div>
                        </div>
                        <div class="skeleton-wave h-3 rounded bg-[#F9F2F0] w-28 hidden md:block"></div>
                        <div class="skeleton-wave h-4 rounded bg-[#F9F2F0] w-10"></div>
                        <div class="skeleton-wave h-3 rounded bg-[#F9F2F0] w-16 hidden md:block"></div>
                        <div class="skeleton-wave h-5 w-20 rounded-full bg-[#F9F2F0]"></div>
                        <div class="skeleton-wave h-7 w-20 rounded-lg bg-[#F9F2F0]"></div>
                    </div>
                </div>
            </div>

            <div v-else-if="inventories.length === 0" class="rounded-xl border border-dashed border-[#E6D6D3] bg-white py-14 px-6 text-center">
                <div class="w-12 h-12 mx-auto rounded-full bg-[#F9F2F0] flex items-center justify-center text-[#C77D87]">
                    <PackageOpen class="w-6 h-6" />
                </div>
                <h3 class="font-serif text-lg font-semibold text-[#292323] mt-4">No inventory records found</h3>
                <p class="text-sm text-[#726161] mt-1">Stock data will appear here once products are added to the warehouse.</p>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm text-[#292323]">
                    <thead class="bg-[#FDF9F8] text-[11px] font-medium tracking-wide uppercase text-[#726161] border-b border-[#F0E4E2]">
                        <tr>
                            <th class="px-6 py-3.5 font-medium">Product / SKU</th>
                            <th class="px-6 py-3.5 font-medium">Category</th>
                            <th class="px-6 py-3.5 font-medium">Current Stock</th>
                            <th class="px-6 py-3.5 font-medium">Alert Threshold</th>
                            <th class="px-6 py-3.5 font-medium">Status</th>
                            <th class="px-6 py-3.5 font-medium text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F6ECEA]">
                        <tr v-for="item in inventories" :key="item.id" class="hover:bg-[#FDF9F8] transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-medium text-[#292323]">{{ item.product ? item.product.name : 'Unknown' }}</div>
                                <div class="text-[11px] font-mono text-[#726161]">SKU: {{ item.sku }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-[#726161]">
                                {{ item.product && item.product.category ? item.product.category.name : '—' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold tabular-nums text-[#292323]">{{ item.current_stock }}</span>
                                <span class="text-xs text-[#9A8989] ml-1">units</span>
                            </td>
                            <td class="px-6 py-4 text-xs font-mono tabular-nums text-[#726161]">
                                {{ item.low_stock_threshold }} units
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    :class="item.current_stock <= 0 ? 'bg-[#FCEEEE] text-[#DC5656]' : (item.current_stock <= item.low_stock_threshold ? 'bg-[#FBF3E4] text-[#C98722]' : 'bg-[#EAF6F1] text-[#26966F]')"
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium"
                                >
                                    {{ item.current_stock <= 0 ? 'Out of Stock' : (item.current_stock <= item.low_stock_threshold ? 'Low Stock' : 'In Stock') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button
                                    @click="openAdjustModal(item)"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E4D3CF] bg-white text-xs font-medium text-[#292323] hover:border-[#C77D87] hover:text-[#B26772] transition-colors cursor-pointer"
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
            <div v-if="pagination.last_page > 1" class="p-4 border-t border-[#F0E4E2] flex items-center justify-between text-xs text-[#726161]">
                <span>Page {{ pagination.current_page }} of {{ pagination.last_page }}</span>
                <div class="flex gap-2">
                    <button
                        :disabled="pagination.current_page <= 1"
                        @click="fetchInventory(pagination.current_page - 1)"
                        class="px-3 py-1.5 rounded-lg border border-[#E4D3CF] bg-white text-xs font-medium text-[#292323] hover:border-[#C77D87] hover:text-[#B26772] transition-colors disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                    >
                        Previous
                    </button>
                    <button
                        :disabled="pagination.current_page >= pagination.last_page"
                        @click="fetchInventory(pagination.current_page + 1)"
                        class="px-3 py-1.5 rounded-lg border border-[#E4D3CF] bg-white text-xs font-medium text-[#292323] hover:border-[#C77D87] hover:text-[#B26772] transition-colors disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                    >
                        Next
                    </button>
                </div>
            </div>
        </div>

        <!-- Stock Adjustment Modal -->
        <div v-if="adjustingItem" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#292323]/40 backdrop-blur-sm">
            <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl max-h-[90vh] overflow-y-auto border border-[#F0E4E2] animate-fadeIn">
                <div class="p-6 border-b border-[#F0E4E2] flex items-center justify-between">
                    <div>
                        <h3 class="font-serif text-xl font-semibold text-[#292323]">Adjust Stock</h3>
                        <p class="text-xs text-[#726161] mt-0.5">{{ adjustingItem.product?.name }}</p>
                    </div>
                    <button @click="adjustingItem = null" class="text-[#9A8989] hover:text-[#292323] hover:bg-[#F9F2F0] p-1.5 rounded-lg transition-colors cursor-pointer">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <form @submit.prevent="saveAdjustment" class="p-6 space-y-4">
                    <div class="bg-[#FDF5F3] p-3 rounded-lg flex justify-between text-sm font-medium text-[#726161]">
                        <span>Current Available:</span>
                        <span class="font-semibold tabular-nums text-[#292323]">{{ adjustingItem.current_stock }} units</span>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#726161] mb-1.5">Adjustment Type</label>
                        <select
                            v-model="adjustForm.type"
                            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                        >
                            <option value="stock_in">Stock In (+) - New Shipment Received</option>
                            <option value="stock_out">Stock Out (-) - Waste / Damage</option>
                            <option value="adjustment">Manual Count Adjustment</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#726161] mb-1.5">
                            {{ adjustForm.type === 'adjustment' ? 'New Total Stock' : 'Quantity Units' }} *
                        </label>
                        <input
                            v-model.number="adjustForm.quantity"
                            type="number"
                            required
                            min="1"
                            placeholder="e.g. 50"
                            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm tabular-nums text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#726161] mb-1.5">Reason / Notes</label>
                        <input
                            v-model="adjustForm.notes"
                            type="text"
                            placeholder="e.g. Batch #SF-2026 Restock"
                            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                        />
                    </div>

                    <div class="pt-4 border-t border-[#F6ECEA] flex items-center justify-end gap-3">
                        <button
                            type="button"
                            @click="adjustingItem = null"
                            class="px-4 py-2 rounded-lg text-sm font-medium text-[#726161] hover:bg-[#F9F2F0] transition-colors cursor-pointer"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="savingAdjust"
                            class="px-5 py-2.5 rounded-lg text-sm font-medium bg-[#C77D87] text-white hover:bg-[#B26772] transition-colors inline-flex items-center gap-2 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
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
import { AlertTriangle, Sliders, X, Loader2, PackageOpen } from 'lucide-vue-next';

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
        inventories.value = res.data.data;
        pagination.value = {
            current_page: res.data.current_page,
            last_page: res.data.last_page,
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
