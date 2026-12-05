<template>
  <div>
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
      <div>
        <p class="text-[11px] font-medium tracking-wide uppercase text-[#726161] mb-1.5">
          Account
        </p>
        <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-[#292323]">
          Saved Addresses
        </h2>
      </div>
      <button
        @click="openAddModal"
        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-medium bg-[#292323] text-white hover:bg-[#3F3636] transition-colors cursor-pointer"
      >
        <Plus class="w-4 h-4" />
        Add New Address
      </button>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center py-12 text-sm text-[#726161]">
      Loading saved addresses...
    </div>

    <!-- Empty -->
    <div
      v-else-if="addresses.length === 0"
      class="rounded-xl border border-dashed border-[#E6D6D3] bg-white py-14 px-6 text-center"
    >
      <div class="w-12 h-12 rounded-full bg-[#F9F2F0] text-[#C77D87] flex items-center justify-center mx-auto mb-4">
        <MapPin class="w-5 h-5" />
      </div>
      <h3 class="font-serif text-xl font-semibold text-[#292323]">No saved addresses yet</h3>
      <p class="text-sm text-[#726161] mt-1">Add a delivery address for faster checkout.</p>
    </div>

    <!-- Address Cards -->
    <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div
        v-for="addr in addresses"
        :key="addr.id"
        class="rounded-xl p-5 flex flex-col justify-between gap-4 border transition-all duration-200"
        :class="addr.is_default ? 'bg-[#FDF9F8] border-[#C77D87]' : 'bg-white border-[#F0E4E2] hover:shadow-md'"
      >
        <div class="space-y-1.5">
          <div class="flex items-center justify-between mb-2">
            <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#292323]">
              <MapPin class="w-4 h-4 text-[#C77D87]" />
              {{ addr.name }}
            </span>
            <span
              v-if="addr.is_default"
              class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#EAF6F1] text-[#26966F]"
            >
              Default
            </span>
          </div>
          <p class="text-sm text-[#292323]">{{ addr.address_line_1 }}</p>
          <p v-if="addr.address_line_2" class="text-sm text-[#726161]">{{ addr.address_line_2 }}</p>
          <p class="text-sm text-[#3F3636]">{{ addr.city }}, {{ addr.state }} - {{ addr.postal_code }}</p>
          <p class="text-xs text-[#726161] tabular-nums">Phone: {{ addr.phone }}</p>
        </div>

        <div class="pt-3 border-t border-[#F0E4E2] mt-4 flex items-center justify-between text-xs">
          <button
            v-if="!addr.is_default"
            @click="setDefault(addr.id)"
            class="font-medium text-[#AD626D] hover:underline cursor-pointer"
          >
            Set as Default
          </button>
          <span v-else class="text-[#9A8989]">Default Address</span>

          <div class="flex items-center gap-3">
            <button
              @click="editAddress(addr)"
              class="font-medium text-[#726161] hover:text-[#292323] transition-colors cursor-pointer"
            >
              Edit
            </button>
            <button
              @click="deleteAddress(addr.id)"
              class="font-medium text-[#DC5656] hover:bg-[#FCEEEE] px-2 py-1 rounded-lg transition-colors cursor-pointer"
            >
              Delete
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4">
      <div @click="showModal = false" class="fixed inset-0 bg-[#292323]/40 backdrop-blur-sm"></div>
      <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 max-h-[90vh] overflow-y-auto z-10 border border-[#F0E4E2]">
        <div class="flex items-center justify-between mb-5">
          <h3 class="font-serif text-xl font-semibold text-[#292323]">
            {{ editingId ? 'Edit Address' : 'Add New Address' }}
          </h3>
          <button
            type="button"
            @click="showModal = false"
            class="w-8 h-8 flex items-center justify-center rounded-lg text-[#726161] hover:bg-[#F9F2F0] hover:text-[#292323] transition-colors cursor-pointer"
          >
            <X class="w-4 h-4" />
          </button>
        </div>

        <form @submit.prevent="saveAddress" class="space-y-4">
          <div>
            <label class="block text-xs font-medium text-[#726161] mb-1.5">Full Name *</label>
            <input
              v-model="form.name"
              required
              class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
            />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#726161] mb-1.5">Phone Number *</label>
            <input
              v-model="form.phone"
              required
              type="tel"
              class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
            />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#726161] mb-1.5">Address Line 1 *</label>
            <input
              v-model="form.address_line_1"
              required
              class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
            />
          </div>
          <div>
            <label class="block text-xs font-medium text-[#726161] mb-1.5">Address Line 2 (Optional)</label>
            <input
              v-model="form.address_line_2"
              class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
            />
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">City *</label>
              <input
                v-model="form.city"
                required
                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
              />
            </div>
            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">State *</label>
              <input
                v-model="form.state"
                required
                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
              />
            </div>
          </div>
          <div>
            <label class="block text-xs font-medium text-[#726161] mb-1.5">PIN Code *</label>
            <input
              v-model="form.postal_code"
              required
              class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
            />
          </div>

          <div class="flex justify-end gap-2 pt-3">
            <button
              type="button"
              @click="showModal = false"
              class="px-5 py-2.5 rounded-lg text-sm font-medium bg-white text-[#292323] border border-[#E4D3CF] hover:border-[#C77D87] hover:text-[#B26772] transition-colors cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="px-5 py-2.5 rounded-lg text-sm font-medium bg-[#C77D87] text-white hover:bg-[#B26772] transition-colors cursor-pointer"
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
import { Plus, MapPin, X } from 'lucide-vue-next';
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
