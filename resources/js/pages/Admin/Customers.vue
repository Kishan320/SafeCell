<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-serif text-2xl font-bold text-charcoal">Registered Customers</h1>
                <p class="text-sm text-neutral-500">Manage buyer accounts, review activity and manage access</p>
            </div>
            <div class="w-full sm:w-72 relative">
                <Search class="w-4 h-4 text-neutral-400 absolute left-3 top-1/2 -translate-y-1/2" />
                <input
                    v-model="searchQuery"
                    @input="debounceSearch"
                    type="text"
                    placeholder="Search customer name, email, phone..."
                    class="w-full pl-9 pr-3 py-2 text-sm border border-neutral-200 rounded-lg focus:ring-1 focus:ring-charcoal outline-none bg-white"
                />
            </div>
        </div>

        <!-- Customers Table Card -->
        <div class="bg-white rounded-xl shadow-sm border border-neutral-100 overflow-hidden">
            <div v-if="loading" class="p-12 text-center">
                <Loader2 class="w-8 h-8 animate-spin text-charcoal mx-auto mb-2" />
                <p class="text-sm text-neutral-500">Loading customers...</p>
            </div>

            <div v-else-if="customers.length === 0" class="p-12 text-center text-neutral-500">
                No customer accounts found.
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm text-neutral-600">
                    <thead class="bg-warm-ivory text-xs uppercase text-neutral-500 font-semibold tracking-wider border-b border-neutral-200">
                        <tr>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Phone</th>
                            <th class="px-6 py-4">Orders</th>
                            <th class="px-6 py-4">Joined Date</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        <tr v-for="user in customers" :key="user.id" class="hover:bg-cream/40 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-9 h-9 rounded-full bg-blush/40 text-charcoal font-bold flex items-center justify-center shrink-0">
                                        {{ user.name.charAt(0).toUpperCase() }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-charcoal">{{ user.name }}</p>
                                        <p class="text-xs text-neutral-400">{{ user.email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs font-mono">
                                {{ user.phone || '—' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 bg-warm-ivory text-charcoal rounded-full text-xs font-semibold">
                                    {{ user.orders_count ?? 0 }} orders
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-neutral-500">
                                {{ formatDate(user.created_at) }}
                            </td>
                            <td class="px-6 py-4">
                                <span :class="user.status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700'" class="px-2 py-0.5 rounded text-xs font-medium capitalize">
                                    {{ user.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button
                                    @click="toggleStatus(user)"
                                    :class="user.status === 'active' ? 'text-amber-600 hover:bg-amber-50' : 'text-emerald-600 hover:bg-emerald-50'"
                                    class="px-2.5 py-1 rounded text-xs font-medium border border-current transition-colors"
                                >
                                    {{ user.status === 'active' ? 'Deactivate' : 'Activate' }}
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
                        @click="fetchCustomers(pagination.current_page - 1)"
                        class="px-3 py-1 border border-neutral-200 rounded hover:bg-warm-ivory disabled:opacity-50"
                    >
                        Previous
                    </button>
                    <button
                        :disabled="pagination.current_page >= pagination.last_page"
                        @click="fetchCustomers(pagination.current_page + 1)"
                        class="px-3 py-1 border border-neutral-200 rounded hover:bg-warm-ivory disabled:opacity-50"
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
import { Search, Loader2 } from '@lucide/vue';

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
        customers.value = res.data.data.data;
        pagination.value = {
            current_page: res.data.data.current_page,
            last_page: res.data.data.last_page,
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
