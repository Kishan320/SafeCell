<template>
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Registered Customers</h1>
                <p class="text-sm text-muted-foreground">Manage buyer accounts, review activity and manage access</p>
            </div>
            <div class="w-full sm:w-72 relative">
                <Search class="w-4 h-4 text-muted-foreground absolute left-3 top-1/2 -translate-y-1/2" />
                <input
                    v-model="searchQuery"
                    @input="debounceSearch"
                    type="text"
                    placeholder="Search customer name, email, phone..."
                    class="w-full pl-9 pr-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                />
            </div>
        </div>

        <!-- Customers Table Card -->
        <div class="bg-card rounded-xl shadow-sm border border-border overflow-hidden">
            <div v-if="loading" class="p-12 text-center">
                <Loader2 class="w-8 h-8 animate-spin text-primary mx-auto mb-2" />
                <p class="text-sm text-muted-foreground">Loading customers...</p>
            </div>

            <div v-else-if="customers.length === 0" class="p-12 text-center text-muted-foreground">
                No customer accounts found.
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm text-foreground">
                    <thead class="bg-muted text-xs uppercase text-muted-foreground font-semibold tracking-wider border-b border-border">
                        <tr>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Phone</th>
                            <th class="px-6 py-4">Orders</th>
                            <th class="px-6 py-4">Joined Date</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <tr v-for="user in customers" :key="user.id" class="hover:bg-muted transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-9 h-9 rounded-full bg-secondary text-secondary-foreground font-bold flex items-center justify-center shrink-0">
                                        {{ user.name.charAt(0).toUpperCase() }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-foreground">{{ user.name }}</p>
                                        <p class="text-xs text-muted-foreground">{{ user.email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs font-mono">
                                {{ user.phone || '—' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 bg-muted text-foreground rounded-full text-xs font-semibold">
                                    {{ user.orders_count ?? 0 }} orders
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-muted-foreground">
                                {{ formatDate(user.created_at) }}
                            </td>
                            <td class="px-6 py-4">
                                <span :class="user.status === 'active' ? 'bg-positive-bg text-positive' : 'bg-danger-bg text-danger'" class="px-2 py-0.5 rounded-full text-xs font-semibold capitalize">
                                    {{ user.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button
                                    @click="toggleStatus(user)"
                                    :class="user.status === 'active' ? 'text-warning hover:bg-warning-bg' : 'text-positive hover:bg-positive-bg'"
                                    class="px-2.5 py-1 rounded-lg text-xs font-medium border border-current transition-colors"
                                >
                                    {{ user.status === 'active' ? 'Deactivate' : 'Activate' }}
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
                        @click="fetchCustomers(pagination.current_page - 1)"
                        class="px-3 py-1 border border-border rounded-lg hover:bg-muted disabled:opacity-50"
                    >
                        Previous
                    </button>
                    <button
                        :disabled="pagination.current_page >= pagination.last_page"
                        @click="fetchCustomers(pagination.current_page + 1)"
                        class="px-3 py-1 border border-border rounded-lg hover:bg-muted disabled:opacity-50"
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
