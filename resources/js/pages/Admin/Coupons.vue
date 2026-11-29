<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Promotional Coupons</h1>
                <p class="text-sm text-muted-foreground">Configure discount codes, limits and campaigns</p>
            </div>
            <button
                @click="openModal()"
                class="inline-flex items-center justify-center space-x-2 px-5 py-2.5 bg-primary hover:bg-primary/90 text-primary-foreground rounded-lg text-sm font-medium transition-colors shadow-sm"
            >
                <Plus class="w-4 h-4" />
                <span>Create Coupon</span>
            </button>
        </div>

        <!-- Coupons Table Card -->
        <div class="bg-card rounded-xl shadow-sm border border-border overflow-hidden">
            <div v-if="loading" class="p-12 text-center">
                <Loader2 class="w-8 h-8 animate-spin text-primary mx-auto mb-2" />
                <p class="text-sm text-muted-foreground">Loading coupons...</p>
            </div>

            <div v-else-if="coupons.length === 0" class="p-12 text-center text-muted-foreground">
                No active coupons found. Click "Create Coupon" to start a campaign.
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm text-foreground">
                    <thead class="bg-muted text-xs uppercase text-muted-foreground font-semibold tracking-wider border-b border-border">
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
                    <tbody class="divide-y divide-border">
                        <tr v-for="coupon in coupons" :key="coupon.id" class="hover:bg-muted transition-colors">
                            <td class="px-6 py-4 font-mono font-bold text-foreground">
                                <span class="px-2 py-1 bg-muted border border-border rounded-lg">
                                    {{ coupon.code }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-medium text-foreground">
                                {{ coupon.title }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-positive">
                                {{ coupon.type === 'percent' ? `${coupon.value}% OFF` : `₹${coupon.value} OFF` }}
                            </td>
                            <td class="px-6 py-4 text-xs">
                                {{ coupon.min_purchase ? `₹${coupon.min_purchase}` : 'No minimum' }}
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="font-medium text-foreground">{{ coupon.usages_count ?? 0 }}</span>
                                <span v-if="coupon.usage_limit" class="text-muted-foreground"> / {{ coupon.usage_limit }}</span>
                                <span v-else class="text-muted-foreground"> / ∞</span>
                            </td>
                            <td class="px-6 py-4">
                                <span :class="coupon.status ? 'bg-positive-bg text-positive' : 'bg-danger-bg text-danger'" class="px-2.5 py-0.5 rounded-full text-xs font-semibold">
                                    {{ coupon.status ? 'Active' : 'Disabled' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button
                                    @click="openModal(coupon)"
                                    class="p-1.5 hover:bg-muted text-muted-foreground hover:text-foreground rounded transition-colors"
                                    title="Edit"
                                >
                                    <Edit2 class="w-4 h-4" />
                                </button>
                                <button
                                    @click="deleteCoupon(coupon.id)"
                                    class="p-1.5 hover:bg-danger-bg text-muted-foreground hover:text-danger rounded transition-colors"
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
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
            <div class="bg-card rounded-xl max-w-lg w-full shadow-2xl overflow-hidden border border-border animate-fadeIn">
                <div class="p-6 border-b border-border flex items-center justify-between">
                    <h3 class="text-lg font-bold text-foreground">
                        {{ editingId ? 'Edit Coupon' : 'Create Coupon' }}
                    </h3>
                    <button @click="closeModal" class="text-muted-foreground hover:text-foreground p-1">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <form @submit.prevent="saveCoupon" class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-foreground mb-1">Coupon Code *</label>
                            <input
                                v-model="form.code"
                                type="text"
                                required
                                placeholder="GLOW20"
                                class="w-full px-3 py-2 text-sm uppercase font-mono bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-foreground mb-1">Title *</label>
                            <input
                                v-model="form.title"
                                type="text"
                                required
                                placeholder="Glow Season 20% Off"
                                class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-foreground mb-1">Type *</label>
                            <select
                                v-model="form.type"
                                class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                            >
                                <option value="percent">Percentage (%)</option>
                                <option value="flat">Flat Amount (₹)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-foreground mb-1">Discount Value *</label>
                            <input
                                v-model.number="form.value"
                                type="number"
                                required
                                min="0"
                                step="any"
                                placeholder="20"
                                class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-foreground mb-1">Min. Purchase (₹)</label>
                            <input
                                v-model.number="form.min_purchase"
                                type="number"
                                min="0"
                                placeholder="999"
                                class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-foreground mb-1">Max Discount (₹, for %)</label>
                            <input
                                v-model.number="form.max_discount"
                                type="number"
                                min="0"
                                placeholder="500"
                                class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-foreground mb-1">Total Usage Limit</label>
                            <input
                                v-model.number="form.usage_limit"
                                type="number"
                                min="1"
                                placeholder="Optional"
                                class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                            />
                        </div>
                        <div class="flex items-center pt-5">
                            <label class="flex items-center space-x-2 text-xs font-medium text-foreground cursor-pointer">
                                <input v-model="form.status" type="checkbox" class="rounded accent-primary focus:ring-0" />
                                <span>Active & Redeemable</span>
                            </label>
                        </div>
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
