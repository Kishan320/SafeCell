<template>
  <div>
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-xl font-bold text-foreground">
        Saved Addresses
      </h2>
      <button
        @click="openAddModal"
        class="px-4 py-2 rounded-lg bg-primary text-primary-foreground text-xs font-semibold hover:bg-primary/90 transition"
      >
        + Add New Address
      </button>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center py-12 text-xs text-muted-foreground">
      Loading saved addresses...
    </div>

    <!-- Empty -->
    <div v-else-if="addresses.length === 0" class="text-center py-12 bg-muted rounded-xl border border-border p-6">
      <p class="text-xs text-muted-foreground">You have no saved addresses yet.</p>
    </div>

    <!-- Address Cards -->
    <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div
        v-for="addr in addresses"
        :key="addr.id"
        class="border rounded-xl p-4 text-xs relative flex flex-col justify-between"
        :class="addr.is_default ? 'border-primary bg-muted' : 'border-border bg-card'"
      >
        <div>
          <div class="flex items-center justify-between mb-2">
            <span class="font-bold text-foreground text-sm">{{ addr.name }}</span>
            <span v-if="addr.is_default" class="px-2 py-0.5 rounded-full bg-primary text-primary-foreground text-[10px] font-bold">
              Default
            </span>
          </div>
          <p class="text-foreground leading-relaxed">{{ addr.address_line_1 }}</p>
          <p v-if="addr.address_line_2" class="text-muted-foreground">{{ addr.address_line_2 }}</p>
          <p class="text-foreground">{{ addr.city }}, {{ addr.state }} - {{ addr.postal_code }}</p>
          <p class="text-muted-foreground mt-2">Phone: {{ addr.phone }}</p>
        </div>

        <div class="pt-4 border-t border-border mt-4 flex items-center justify-between text-[11px]">
          <button
            v-if="!addr.is_default"
            @click="setDefault(addr.id)"
            class="text-foreground hover:text-primary font-semibold underline"
          >
            Set as Default
          </button>
          <span v-else class="text-muted-foreground">Default Address</span>

          <div class="flex space-x-2">
            <button @click="editAddress(addr)" class="text-muted-foreground hover:text-foreground font-semibold underline">Edit</button>
            <button @click="deleteAddress(addr.id)" class="text-danger hover:text-danger/80 font-semibold underline">Delete</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4">
      <div @click="showModal = false" class="fixed inset-0 bg-black/40 backdrop-blur-sm"></div>
      <div class="relative bg-card rounded-xl max-w-md w-full p-6 shadow-2xl z-10 border border-border">
        <h3 class="text-lg font-bold text-foreground mb-4">
          {{ editingId ? 'Edit Address' : 'Add New Address' }}
        </h3>

        <form @submit.prevent="saveAddress" class="space-y-3 text-xs">
          <div>
            <label class="block font-semibold text-foreground mb-1">Full Name *</label>
            <input v-model="form.name" required class="w-full p-2.5 bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30" />
          </div>
          <div>
            <label class="block font-semibold text-foreground mb-1">Phone Number *</label>
            <input v-model="form.phone" required type="tel" class="w-full p-2.5 bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30" />
          </div>
          <div>
            <label class="block font-semibold text-foreground mb-1">Address Line 1 *</label>
            <input v-model="form.address_line_1" required class="w-full p-2.5 bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30" />
          </div>
          <div>
            <label class="block font-semibold text-foreground mb-1">Address Line 2 (Optional)</label>
            <input v-model="form.address_line_2" class="w-full p-2.5 bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30" />
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold text-foreground mb-1">City *</label>
              <input v-model="form.city" required class="w-full p-2.5 bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30" />
            </div>
            <div>
              <label class="block font-semibold text-foreground mb-1">State *</label>
              <input v-model="form.state" required class="w-full p-2.5 bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30" />
            </div>
          </div>
          <div>
            <label class="block font-semibold text-foreground mb-1">PIN Code *</label>
            <input v-model="form.postal_code" required class="w-full p-2.5 bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30" />
          </div>

          <div class="pt-3 flex space-x-2">
            <button
              type="button"
              @click="showModal = false"
              class="flex-1 py-2.5 border border-border rounded-lg bg-card text-foreground font-bold hover:bg-muted"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="flex-1 py-2.5 bg-primary text-primary-foreground rounded-lg font-bold hover:bg-primary/90"
            >
              Save Address
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import addressService from '@/services/addressService';
import { useToastStore } from '@/stores/toastStore';

const toast = useToastStore();
const addresses = ref([]);
const loading = ref(true);

const showModal = ref(false);
const editingId = ref(null);
const form = ref({
  name: '',
  phone: '',
  address_line_1: '',
  address_line_2: '',
  city: '',
  state: '',
  postal_code: '',
  country: 'India',
});

const loadAddresses = async () => {
  loading.value = true;
  try {
    const res = await addressService.getAddresses();
    if (res.success && res.data) {
      addresses.value = res.data;
    }
  } catch (err) {
    console.error(err);
  } finally {
    loading.value = false;
  }
};

const openAddModal = () => {
  editingId.value = null;
  form.value = {
    name: '',
    phone: '',
    address_line_1: '',
    address_line_2: '',
    city: '',
    state: '',
    postal_code: '',
    country: 'India',
  };
  showModal.value = true;
};

const editAddress = (addr) => {
  editingId.value = addr.id;
  form.value = { ...addr };
  showModal.value = true;
};

const saveAddress = async () => {
  try {
    if (editingId.value) {
      const res = await addressService.updateAddress(editingId.value, form.value);
      if (res.success) toast.success('Address updated.');
    } else {
      const res = await addressService.createAddress(form.value);
      if (res.success) toast.success('Address added.');
    }
    showModal.value = false;
    loadAddresses();
  } catch (err) {
    toast.error('Failed to save address.');
  }
};

const deleteAddress = async (id) => {
  if (!confirm('Delete this address?')) return;
  try {
    await addressService.deleteAddress(id);
    toast.info('Address removed.');
    loadAddresses();
  } catch (err) {
    toast.error('Could not delete address.');
  }
};

const setDefault = async (id) => {
  try {
    await addressService.setDefaultAddress(id);
    toast.success('Default address updated.');
    loadAddresses();
  } catch (err) {}
};

onMounted(() => {
  loadAddresses();
});
</script>
