<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] leading-tight">Registered Customers</h1>
                <p class="text-sm text-[#726161] mt-1">Manage buyer accounts, review activity and manage access</p>
            </div>
            <div class="w-full sm:w-72 relative shrink-0">
                <Search class="w-4 h-4 text-[#8B7B7B] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input
                    v-model="searchQuery"
                    @input="debounceSearch"
                    type="text"
                    placeholder="Search customer name, email, phone..."
                    class="w-full pl-9 pr-3 py-2 text-sm rounded-lg border border-[#E6D6D3] bg-[#FFFDFC] text-[#292323] placeholder-[#9A8989] focus:outline-none focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 transition"
                />
            </div>
        </div>

        <!-- Customers Table Card -->
        <div class="bg-white rounded-xl border border-[#F0E4E2] overflow-hidden">
            <div v-if="loading" class="p-6 space-y-4">
                <div class="skeleton-wave h-10 rounded-lg bg-[#F5E8E6]"></div>
                <div class="divide-y divide-[#F6ECEA]">
                    <div v-for="n in 6" :key="n" class="flex items-center gap-4 py-4">
                        <div class="skeleton-wave h-9 w-9 rounded-full bg-[#F5E8E6] shrink-0"></div>
                        <div class="flex-1 space-y-2">
                            <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-40"></div>
                            <div class="skeleton-wave h-2 rounded bg-[#F5E8E6] w-56"></div>
                        </div>
                        <div class="skeleton-wave h-5 w-20 rounded-full bg-[#F5E8E6] hidden md:block"></div>
                        <div class="skeleton-wave h-3 rounded bg-[#F5E8E6] w-20 hidden md:block"></div>
                        <div class="skeleton-wave h-5 w-16 rounded-full bg-[#F5E8E6]"></div>
                        <div class="skeleton-wave h-7 w-24 rounded-lg bg-[#F5E8E6]"></div>
                    </div>
                </div>
            </div>

            <div v-else-if="customers.length === 0" class="p-6">
                <div class="flex flex-col items-center justify-center text-center py-14 px-6 rounded-xl border border-dashed border-[#E6D6D3] bg-white">
                    <div class="w-12 h-12 rounded-full bg-[#F9F2F0] flex items-center justify-center text-[#C77D87] mb-4">
                        <Users class="w-6 h-6" />
                    </div>
                    <h3 class="font-serif text-2xl font-semibold text-[#292323]">No customers found</h3>
                    <p class="text-sm text-[#726161] max-w-md mt-2 leading-relaxed">No customer accounts match your search.</p>
                </div>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm text-[#292323]">
                    <thead>
                        <tr class="border-b border-[#F0E4E2] bg-[#FDF9F8]">
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Customer</th>
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Phone</th>
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Orders</th>
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Joined Date</th>
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] whitespace-nowrap">Status</th>
                            <th class="px-6 py-3 text-[11px] font-medium tracking-wide uppercase text-[#726161] text-right whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F6ECEA]">
                        <tr v-for="user in customers" :key="user.id" class="hover:bg-[#FDF9F8] transition-colors">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-[#292323] text-white text-xs font-semibold flex items-center justify-center shrink-0">
                                        {{ user.name.charAt(0).toUpperCase() }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-[#292323]">{{ user.name }}</p>
                                        <p class="text-xs text-[#726161]">{{ user.email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3.5 font-mono text-xs tabular-nums text-[#3F3636]">
                                {{ user.phone || '—' }}
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium tabular-nums bg-[#FDF5F3] text-[#AD626D]">
                                    {{ user.orders_count ?? 0 }} orders
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-xs text-[#726161] tabular-nums whitespace-nowrap">
                                {{ formatDate(user.created_at) }}
                            </td>
                            <td class="px-6 py-3.5">
                                <span :class="user.status === 'active' ? 'bg-[#EAF6F1] text-[#26966F]' : 'bg-[#FCEEEE] text-[#DC5656]'" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium capitalize">
                                    {{ user.status }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end">
                                    <button
                                        type="button"
                                        @click="toggleStatus(user)"
                                        :class="user.status === 'active'
                                            ? 'bg-white text-[#C98722] border-[#E6D6D3] hover:border-[#C98722]'
                                            : 'bg-white text-[#26966F] border-[#E6D6D3] hover:border-[#26966F]'"
                                        class="px-3 py-1.5 rounded-lg text-xs font-medium border transition-colors cursor-pointer"
                                    >
                                        {{ user.status === 'active' ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </div>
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
                        @click="fetchCustomers(pagination.current_page - 1)"
                        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg border border-[#E6D6D3] bg-white text-[#292323] hover:border-[#C77D87] disabled:opacity-40 disabled:cursor-not-allowed transition-colors cursor-pointer"
                    >
                        <ChevronLeft class="w-3.5 h-3.5" />
                        Previous
                    </button>
                    <button
                        type="button"
                        :disabled="pagination.current_page >= pagination.last_page"
                        @click="fetchCustomers(pagination.current_page + 1)"
                        class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg border border-[#E6D6D3] bg-white text-[#292323] hover:border-[#C77D87] disabled:opacity-40 disabled:cursor-not-allowed transition-colors cursor-pointer"
                    >
                        Next
                        <ChevronRight class="w-3.5 h-3.5" />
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
import { ChevronLeft, ChevronRight, Search, Users } from 'lucide-vue-next';

const toast = useToastStore();
const customers = ref([]);
const loading = ref(true);
const searchQuery = ref('');
const pagination = ref({ current_page: 1, last_page: 1 });

let searchTimeout = null;
function debounceSearch() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        fetchCustomers(1);
    }, 400);
}

async function fetchCustomers(page = 1) {
    loading.value = true;
    try {
        const params = { page };
        if (searchQuery.value.trim()) {
            params.search = searchQuery.value.trim();
        }
        const res = await adminService.getCustomers(params);
        customers.value = res.data.data;
        pagination.value = {
            current_page: res.data.current_page,
            last_page: res.data.last_page,
        };
    } catch (err) {
        toast.error('Failed to load customers');
    } finally {
        loading.value = false;
    }
}

async function toggleStatus(user) {
    try {
        await adminService.toggleCustomerStatus(user.id);
        user.status = user.status === 'active' ? 'inactive' : 'active';
        toast.success(`User status changed to ${user.status}`);
    } catch (err) {
        toast.error('Failed to toggle user status');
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

onMounted(() => {
    fetchCustomers();
});
</script>
