<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323]">Promotional Coupons</h1>
                <p class="text-sm text-[#726161] mt-1">Configure discount codes, limits and campaigns</p>
            </div>
            <button
                @click="openModal()"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg text-sm font-medium bg-[#C77D87] text-white hover:bg-[#B26772] transition-colors cursor-pointer"
            >
                <Plus class="w-4 h-4" />
                <span>Create Coupon</span>
            </button>
        </div>

        <!-- Coupons Table Card -->
        <div class="bg-white rounded-xl border border-[#F0E4E2] overflow-hidden">
            <div v-if="loading" class="p-6 space-y-4">
                <div class="skeleton-wave h-10 rounded-lg bg-[#F9F2F0]"></div>
                <div class="divide-y divide-[#F6ECEA]">
                    <div v-for="n in 6" :key="n" class="flex items-center gap-4 py-4">
                        <div class="skeleton-wave h-7 w-28 rounded-lg bg-[#F9F2F0]"></div>
                        <div class="flex-1 space-y-2">
                            <div class="skeleton-wave h-3 rounded bg-[#F9F2F0] w-44"></div>
                        </div>
                        <div class="skeleton-wave h-3 rounded bg-[#F9F2F0] w-20 hidden md:block"></div>
                        <div class="skeleton-wave h-3 rounded bg-[#F9F2F0] w-16 hidden md:block"></div>
                        <div class="skeleton-wave h-3 rounded bg-[#F9F2F0] w-16 hidden md:block"></div>
                        <div class="skeleton-wave h-5 w-16 rounded-full bg-[#F9F2F0]"></div>
                        <div class="flex gap-1">
                            <div class="skeleton-wave h-6 w-6 rounded bg-[#F9F2F0]"></div>
                            <div class="skeleton-wave h-6 w-6 rounded bg-[#F9F2F0]"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else-if="coupons.length === 0" class="rounded-xl border border-dashed border-[#E6D6D3] bg-white py-14 px-6 text-center">
                <div class="w-12 h-12 mx-auto rounded-full bg-[#F9F2F0] flex items-center justify-center text-[#C77D87]">
                    <TicketPercent class="w-6 h-6" />
                </div>
                <h3 class="font-serif text-lg font-semibold text-[#292323] mt-4">No active coupons found</h3>
                <p class="text-sm text-[#726161] mt-1">Click "Create Coupon" to start a campaign.</p>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm text-[#292323]">
                    <thead class="bg-[#FDF9F8] text-[11px] font-medium tracking-wide uppercase text-[#726161] border-b border-[#F0E4E2]">
                        <tr>
                            <th class="px-6 py-3.5 font-medium">Coupon Code</th>
                            <th class="px-6 py-3.5 font-medium">Title</th>
                            <th class="px-6 py-3.5 font-medium">Discount</th>
                            <th class="px-6 py-3.5 font-medium">Min. Spend</th>
                            <th class="px-6 py-3.5 font-medium">Usage</th>
                            <th class="px-6 py-3.5 font-medium">Status</th>
                            <th class="px-6 py-3.5 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F6ECEA]">
                        <tr v-for="coupon in coupons" :key="coupon.id" class="hover:bg-[#FDF9F8] transition-colors">
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-lg bg-[#FDF5F3] border border-[#F0E4E2] font-mono text-xs font-semibold text-[#AD626D]">
                                    {{ coupon.code }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-medium text-[#292323]">
                                {{ coupon.title }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold tabular-nums text-[#26966F]">
                                    {{ coupon.type === 'percent' ? `${coupon.value}% OFF` : `₹${coupon.value} OFF` }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm tabular-nums text-[#726161]">
                                {{ coupon.min_purchase ? `₹${coupon.min_purchase}` : 'No minimum' }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <span class="font-medium tabular-nums text-[#292323]">{{ coupon.usages_count ?? 0 }}</span>
                                <span v-if="coupon.usage_limit" class="text-[#9A8989]"> / {{ coupon.usage_limit }}</span>
                                <span v-else class="text-[#9A8989]"> / ∞</span>
                            </td>
                            <td class="px-6 py-4">
                                <span :class="coupon.status ? 'bg-[#EAF6F1] text-[#26966F]' : 'bg-[#FCEEEE] text-[#DC5656]'" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium">
                                    {{ coupon.status ? 'Active' : 'Disabled' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button
                                        @click="openModal(coupon)"
                                        class="p-1.5 rounded-lg text-[#726161] hover:bg-[#F9F2F0] hover:text-[#B26772] transition-colors cursor-pointer"
                                        title="Edit"
                                    >
                                        <Edit2 class="w-4 h-4" />
                                    </button>
                                    <button
                                        @click="deleteCoupon(coupon.id)"
                                        class="p-1.5 rounded-lg text-[#DC5656] hover:bg-[#FCEEEE] transition-colors cursor-pointer"
                                        title="Delete"
                                    >
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add/Edit Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#292323]/40 backdrop-blur-sm">
            <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl max-h-[90vh] overflow-y-auto border border-[#F0E4E2] animate-fadeIn">
                <div class="p-6 border-b border-[#F0E4E2] flex items-center justify-between">
                    <h3 class="font-serif text-xl font-semibold text-[#292323]">
                        {{ editingId ? 'Edit Coupon' : 'Create Coupon' }}
                    </h3>
                    <button @click="closeModal" class="text-[#9A8989] hover:text-[#292323] hover:bg-[#F9F2F0] p-1.5 rounded-lg transition-colors cursor-pointer">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <form @submit.prevent="saveCoupon" class="p-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-[#726161] mb-1.5">Coupon Code *</label>
                            <input
                                v-model="form.code"
                                type="text"
                                required
                                placeholder="GLOW20"
                                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm uppercase font-mono text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-[#726161] mb-1.5">Title *</label>
                            <input
                                v-model="form.title"
                                type="text"
                                required
                                placeholder="Glow Season 20% Off"
                                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-[#726161] mb-1.5">Type *</label>
                            <select
                                v-model="form.type"
                                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                            >
                                <option value="percent">Percentage (%)</option>
                                <option value="flat">Flat Amount (₹)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-[#726161] mb-1.5">Discount Value *</label>
                            <input
                                v-model.number="form.value"
                                type="number"
                                required
                                min="0"
                                step="any"
                                placeholder="20"
                                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm tabular-nums text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-[#726161] mb-1.5">Min. Purchase (₹)</label>
                            <input
                                v-model.number="form.min_purchase"
                                type="number"
                                min="0"
                                placeholder="999"
                                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm tabular-nums text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-[#726161] mb-1.5">Max Discount (₹, for %)</label>
                            <input
                                v-model.number="form.max_discount"
                                type="number"
                                min="0"
                                placeholder="500"
                                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm tabular-nums text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-[#726161] mb-1.5">Total Usage Limit</label>
                            <input
                                v-model.number="form.usage_limit"
                                type="number"
                                min="1"
                                placeholder="Optional"
                                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm tabular-nums text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                            />
                        </div>
                        <div class="flex items-center pt-5">
                            <label class="flex items-center gap-2.5 text-sm font-medium text-[#292323] cursor-pointer">
                                <input v-model="form.status" type="checkbox" class="rounded accent-[#C77D87] focus:ring-0" />
                                <span>Active & Redeemable</span>
                            </label>
                        </div>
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
import { Plus, Edit2, Trash2, X, Loader2, TicketPercent } from 'lucide-vue-next';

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
        coupons.value = res.data;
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
