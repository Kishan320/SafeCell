<template>
  <div class="max-w-xl">
    <h2 class="text-xl font-bold text-foreground mb-6">
      Profile Settings
    </h2>

    <form @submit.prevent="updateProfile" class="space-y-4 text-xs">
      <div>
        <label class="block font-semibold text-foreground mb-1">Full Name</label>
        <input
          v-model="name"
          required
          class="w-full p-2.5 bg-card border border-border rounded-lg text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
        />
      </div>

      <div>
        <label class="block font-semibold text-foreground mb-1">Email Address</label>
        <input
          :value="authStore.user?.email"
          disabled
          class="w-full p-2.5 bg-muted border border-border rounded-lg text-muted-foreground text-sm cursor-not-allowed"
        />
        <p class="text-[11px] text-muted-foreground mt-1">Email cannot be changed directly.</p>
      </div>

      <div>
        <label class="block font-semibold text-foreground mb-1">Phone Number</label>
        <input
          v-model="phone"
          type="tel"
          placeholder="+91 98765 43210"
          class="w-full p-2.5 bg-card border border-border rounded-lg text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
        />
      </div>

      <div class="pt-4 border-t border-border">
        <h3 class="font-bold text-foreground text-sm mb-3">Change Password (Optional)</h3>
        
        <div class="space-y-3">
          <div>
            <label class="block font-semibold text-foreground mb-1">New Password</label>
            <input
              v-model="password"
              type="password"
              minlength="6"
              placeholder="Leave blank to keep current password"
              class="w-full p-2.5 bg-card border border-border rounded-lg text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
            />
          </div>
          <div>
            <label class="block font-semibold text-foreground mb-1">Confirm New Password</label>
            <input
              v-model="passwordConfirmation"
              type="password"
              placeholder="Confirm new password"
              class="w-full p-2.5 bg-card border border-border rounded-lg text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
            />
          </div>
        </div>
      </div>

      <button
        type="submit"
        :disabled="saving"
        class="mt-4 px-8 py-3 rounded-lg bg-primary text-primary-foreground font-bold text-xs uppercase tracking-wider hover:bg-primary/90 transition shadow-sm disabled:opacity-50"
      >
        {{ saving ? 'Saving Changes...' : 'Save Profile Changes' }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { ref } from 'vue';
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
