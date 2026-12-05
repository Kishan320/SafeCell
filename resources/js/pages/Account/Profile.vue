<template>
  <div class="max-w-2xl">
    <div class="mb-6">
      <p class="text-[11px] font-medium tracking-wide uppercase text-[#726161] mb-1.5">
        Account
      </p>
      <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-[#292323]">
        Profile Settings
      </h2>
    </div>

    <!-- Avatar row -->
    <div class="flex items-center gap-4 mb-6 rounded-xl bg-white border border-[#F0E4E2] p-5">
      <div class="w-12 h-12 rounded-full bg-[#292323] text-white font-semibold flex items-center justify-center text-sm shrink-0">
        {{ initials }}
      </div>
      <div class="min-w-0">
        <p class="font-semibold text-sm text-[#292323] truncate">{{ name || authStore.user?.name }}</p>
        <p class="text-xs text-[#726161] truncate">{{ authStore.user?.email }}</p>
      </div>
    </div>

    <form @submit.prevent="updateProfile" class="bg-white rounded-xl border border-[#F0E4E2] p-6 sm:p-8 space-y-5">
      <h3 class="font-serif text-xl font-semibold text-[#292323]">Personal Details</h3>

      <div>
        <label class="block text-xs font-medium text-[#726161] mb-1.5">Full Name</label>
        <input
          v-model="name"
          required
          class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
        />
      </div>

      <div>
        <label class="block text-xs font-medium text-[#726161] mb-1.5">Email Address</label>
        <input
          :value="authStore.user?.email"
          disabled
          class="w-full rounded-lg border border-[#E4D3CF] bg-[#F9F2F0] px-3.5 py-2.5 text-sm text-[#726161] cursor-not-allowed"
        />
        <p class="text-[11px] text-[#9A8989] mt-1.5">Email cannot be changed directly.</p>
      </div>

      <div>
        <label class="block text-xs font-medium text-[#726161] mb-1.5">Phone Number</label>
        <input
          v-model="phone"
          type="tel"
          placeholder="+91 98765 43210"
          class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
        />
      </div>

      <div class="pt-5 border-t border-[#F6ECEA] space-y-5">
        <h3 class="font-serif text-xl font-semibold text-[#292323]">Change Password (Optional)</h3>

        <div>
          <label class="block text-xs font-medium text-[#726161] mb-1.5">New Password</label>
          <input
            v-model="password"
            type="password"
            minlength="6"
            placeholder="Leave blank to keep current password"
            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
          />
        </div>
        <div>
          <label class="block text-xs font-medium text-[#726161] mb-1.5">Confirm New Password</label>
          <input
            v-model="passwordConfirmation"
            type="password"
            placeholder="Confirm new password"
            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
          />
        </div>
      </div>

      <div class="pt-2">
        <button
          type="submit"
          :disabled="saving"
          class="px-5 py-2.5 rounded-lg text-sm font-medium bg-[#C77D87] text-white hover:bg-[#B26772] transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
        >
          {{ saving ? 'Saving Changes...' : 'Save Profile Changes' }}
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { useAuthStore } from '@/stores/authStore';
import { useToastStore } from '@/stores/toastStore';
import authService from '@/services/authService';

const authStore = useAuthStore();
const toast = useToastStore();

const name = ref(authStore.user?.name || '');
const phone = ref(authStore.user?.phone || '');
const password = ref('');
const passwordConfirmation = ref('');
const saving = ref(false);

const initials = computed(() => {
  const parts = (name.value || authStore.user?.name || '').trim().split(/\s+/).filter(Boolean);
  if (parts.length === 0) return 'SC';
  return (parts[0][0] + (parts.length > 1 ? parts[parts.length - 1][0] : '')).toUpperCase();
});

const updateProfile = async () => {
  if (password.value && password.value !== passwordConfirmation.value) {
    toast.error('New passwords do not match.');
    return;
  }

  saving.value = true;
  try {
    const payload = {
      name: name.value,
      phone: phone.value,
    };
    if (password.value) {
      payload.password = password.value;
      payload.password_confirmation = passwordConfirmation.value;
    }

    const res = await authService.updateProfile(payload);
    if (res.success) {
      toast.success('Profile updated successfully.');
      authStore.fetchUser();
      password.value = '';
      passwordConfirmation.value = '';
    }
  } catch (err) {
    toast.error('Failed to update profile.');
  } finally {
    saving.value = false;
  }
};
</script>
