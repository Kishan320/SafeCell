<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-serif text-2xl font-bold text-charcoal">Promotional Coupons</h1>
                <p class="text-sm text-neutral-500">Configure discount codes, limits and campaigns</p>
            </div>
            <button
                @click="openModal()"
                class="inline-flex items-center justify-center space-x-2 px-5 py-2.5 bg-charcoal hover:bg-neutral-800 text-white rounded-lg text-sm font-medium transition-colors shadow-sm"
            >
                <Plus class="w-4 h-4" />
                <span>Create Coupon</span>
            </button>
        </div>

        <!-- Coupons Table Card -->
        <div class="bg-white rounded-xl shadow-sm border border-neutral-100 overflow-hidden">
            <div v-if="loading" class="p-12 text-center">
                <Loader2 class="w-8 h-8 animate-spin text-charcoal mx-auto mb-2" />
                <p class="text-sm text-neutral-500">Loading coupons...</p>
            </div>

            <div v-else-if="coupons.length === 0" class="p-12 text-center text-neutral-500">
                No active coupons found. Click "Create Coupon" to start a campaign.
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm text-neutral-600">
                    <thead class="bg-warm-ivory text-xs uppercase text-neutral-500 font-semibold tracking-wider border-b border-neutral-200">
                        <tr>
                            <th class="px-6 py-4">Coupon Code</th>
                            <th class="px-6 py-4">Title</th>
                            <th class="px-6 py-4">Discount</th>
                            <th class="px-6 py-4">Min. Spend</th>
                            <th class="px-6 py-4">Usage</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        <tr v-for="coupon in coupons" :key="coupon.id" class="hover:bg-cream/40 transition-colors">
                            <td class="px-6 py-4 font-mono font-bold text-charcoal">
                                <span class="px-2 py-1 bg-warm-ivory border border-neutral-200 rounded">
                                    {{ coupon.code }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-medium text-charcoal">
                                {{ coupon.title }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-emerald-700">
                                {{ coupon.type === 'percent' ? `${coupon.value}% OFF` : `₹${coupon.value} OFF` }}
                            </td>
                            <td class="px-6 py-4 text-xs">
                                {{ coupon.min_purchase ? `₹${coupon.min_purchase}` : 'No minimum' }}
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="font-medium text-charcoal">{{ coupon.usages_count ?? 0 }}</span>
                                <span v-if="coupon.usage_limit" class="text-neutral-400"> / {{ coupon.usage_limit }}</span>
                                <span v-else class="text-neutral-400"> / ∞</span>
                            </td>
                            <td class="px-6 py-4">
                                <span :class="coupon.status ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700'" class="px-2 py-0.5 rounded text-xs font-medium">
                                    {{ coupon.status ? 'Active' : 'Disabled' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button
                                    @click="openModal(coupon)"
                                    class="p-1.5 hover:bg-neutral-100 text-neutral-600 hover:text-charcoal rounded transition-colors"
                                    title="Edit"
                                >
                                    <Edit2 class="w-4 h-4" />
                                </button>
                                <button
                                    @click="deleteCoupon(coupon.id)"
                                    class="p-1.5 hover:bg-red-50 text-neutral-400 hover:text-red-600 rounded transition-colors"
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
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-charcoal/50 backdrop-blur-sm">
            <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl overflow-hidden border border-neutral-100 animate-fadeIn">
                <div class="p-6 border-b border-neutral-100 flex items-center justify-between">
                    <h3 class="font-serif text-lg font-bold text-charcoal">
                        {{ editingId ? 'Edit Coupon' : 'Create Coupon' }}
                    </h3>
                    <button @click="closeModal" class="text-neutral-400 hover:text-charcoal p-1">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <form @submit.prevent="saveCoupon" class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-neutral-700 mb-1">Coupon Code *</label>
                            <input
                                v-model="form.code"
                                type="text"
                                required
                                placeholder="GLOW20"
                                class="w-full px-3 py-2 text-sm uppercase font-mono border border-neutral-300 rounded-lg focus:ring-1 focus:ring-charcoal outline-none"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-neutral-700 mb-1">Title *</label>
                            <input
                                v-model="form.title"
                                type="text"
                                required
                                placeholder="Glow Season 20% Off"
                                class="w-full px-3 py-2 text-sm border border-neutral-300 rounded-lg focus:ring-1 focus:ring-charcoal outline-none"
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-neutral-700 mb-1">Type *</label>
                            <select
                                v-model="form.type"
                                class="w-full px-3 py-2 text-sm border border-neutral-300 rounded-lg focus:ring-1 focus:ring-charcoal outline-none bg-white"
                            >
                                <option value="percent">Percentage (%)</option>
                                <option value="flat">Flat Amount (₹)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-neutral-700 mb-1">Discount Value *</label>
                            <input
                                v-model.number="form.value"
                                type="number"
                                required
                                min="0"
                                step="any"
                                placeholder="20"
                                class="w-full px-3 py-2 text-sm border border-neutral-300 rounded-lg focus:ring-1 focus:ring-charcoal outline-none"
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-neutral-700 mb-1">Min. Purchase (₹)</label>
                            <input
                                v-model.number="form.min_purchase"
                                type="number"
                                min="0"
                                placeholder="999"
                                class="w-full px-3 py-2 text-sm border border-neutral-300 rounded-lg focus:ring-1 focus:ring-charcoal outline-none"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-neutral-700 mb-1">Max Discount (₹, for %)</label>
                            <input
                                v-model.number="form.max_discount"
                                type="number"
                                min="0"
                                placeholder="500"
                                class="w-full px-3 py-2 text-sm border border-neutral-300 rounded-lg focus:ring-1 focus:ring-charcoal outline-none"
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-neutral-700 mb-1">Total Usage Limit</label>
                            <input
                                v-model.number="form.usage_limit"
                                type="number"
                                min="1"
                                placeholder="Optional"
                                class="w-full px-3 py-2 text-sm border border-neutral-300 rounded-lg focus:ring-1 focus:ring-charcoal outline-none"
                            />
                        </div>
                        <div class="flex items-center pt-5">
                            <label class="flex items-center space-x-2 text-xs font-medium text-neutral-700 cursor-pointer">
                                <input v-model="form.status" type="checkbox" class="rounded text-charcoal focus:ring-0" />
                                <span>Active & Redeemable</span>
                            </label>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-neutral-100 flex items-center justify-end space-x-3">
                        <button
                            type="button"
                            @click="closeModal"
                            class="px-4 py-2 text-sm text-neutral-600 hover:text-charcoal font-medium"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="saving"
                            class="px-5 py-2 bg-charcoal hover:bg-neutral-800 text-white rounded-lg text-sm font-medium transition-colors flex items-center space-x-2 disabled:opacity-50"
                        >
                            <Loader2 v-if="saving" class="w-4 h-4 animate-spin" />
                            <span>{{ saving ? 'Saving...' : 'Save Coupon' }}</span>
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
const coupons = ref([]);
const loading = ref(true);
const showModal = ref(false);
const saving = ref(false);
const editingId = ref(null);

const form = ref({
    code: '',
    title: '',
    type: 'percent',
    value: 10,
    min_purchase: 0,
    max_discount: null,
    usage_limit: null,
    status: true,
});

async function fetchCoupons() {
    loading.value = true;
    try {
        const res = await adminService.getCoupons();
        coupons.value = res.data.data;
    } catch (err) {
        toast.error('Failed to load coupons');
    } finally {
        loading.value = false;
    }
}

function openModal(coupon = null) {
    if (coupon) {
        editingId.value = coupon.id;
        form.value = {
            code: coupon.code,
            title: coupon.title,
            type: coupon.type,
            value: Number(coupon.value),
            min_purchase: coupon.min_purchase ? Number(coupon.min_purchase) : 0,
            max_discount: coupon.max_discount ? Number(coupon.max_discount) : null,
            usage_limit: coupon.usage_limit || null,
            status: !!coupon.status,
        };
    } else {
        editingId.value = null;
        form.value = {
            code: '',
            title: '',
            type: 'percent',
            value: 10,
            min_purchase: 0,
            max_discount: null,
            usage_limit: null,
            status: true,
        };
    }
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
    editingId.value = null;
}

async function saveCoupon() {
    saving.value = true;
    try {
        if (editingId.value) {
            await adminService.updateCoupon(editingId.value, form.value);
            toast.success('Coupon updated successfully');
        } else {
            await adminService.createCoupon(form.value);
            toast.success('Coupon created successfully');
        }
        closeModal();
        await fetchCoupons();
    } catch (err) {
        toast.error(err.response?.data?.message || 'Error saving coupon');
    } finally {
        saving.value = false;
    }
}

async function deleteCoupon(id) {
    if (!confirm('Are you sure you want to delete this coupon?')) return;
    try {
        await adminService.deleteCoupon(id);
        toast.success('Coupon deleted');
        await fetchCoupons();
    } catch (err) {
        toast.error(err.response?.data?.message || 'Error deleting coupon');
    }
}

onMounted(() => {
    fetchCoupons();
});
</script>
