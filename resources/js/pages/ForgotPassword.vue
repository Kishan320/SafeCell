<template>
  <div class="min-h-[calc(100vh-4rem)] bg-[#FFF9F7] flex items-center justify-center px-4 py-12 sm:py-16">
    <div class="w-full max-w-md rounded-2xl bg-white border border-[#F0E4E2] shadow-sm p-6 sm:p-10 space-y-6">

      <div class="text-center">
        <p class="text-[11px] font-medium tracking-[0.14em] uppercase text-[#AD626D]">Account Recovery</p>
        <h1 class="font-serif text-3xl font-semibold text-[#292323] mt-1">
          Reset Password
        </h1>
        <p class="text-xs text-[#726161] mt-1.5">Enter your registered email address to receive reset instructions.</p>
      </div>

      <div v-if="successMsg" class="bg-[#EAF6F1] border border-[#26966F]/20 text-[#26966F] p-4 rounded-lg text-xs space-y-2">
        <p class="font-semibold">Instructions Sent!</p>
        <p>{{ successMsg }}</p>
        <div v-if="resetToken" class="pt-2 border-t border-[#26966F]/20">
          <p class="font-semibold text-[#292323]">Reset Form:</p>
          <div class="space-y-2 mt-2">
            <input
              v-model="newPassword"
              type="password"
              placeholder="New password (min 6 chars)"
              class="w-full px-3 py-2 bg-white rounded-lg border border-[#E4D3CF] text-xs text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
            />
            <input
              v-model="newPasswordConfirmation"
              type="password"
              placeholder="Confirm new password"
              class="w-full px-3 py-2 bg-white rounded-lg border border-[#E4D3CF] text-xs text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
            />
            <button
              @click="handleResetPassword"
              class="w-full py-2 bg-[#26966F] text-white rounded-lg text-xs font-medium hover:bg-[#1F7F5C] transition-colors cursor-pointer"
            >
              Update Password Now
            </button>
          </div>
        </div>
      </div>

      <form v-else @submit.prevent="handleForgotPassword" class="space-y-4">
        <div>
          <label class="block text-xs font-medium text-[#726161] mb-1.5">Email Address</label>
          <input
            v-model="email"
            type="email"
            required
            placeholder="your.email@example.com"
            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
          />
        </div>

        <button
          type="submit"
          :disabled="loading"
          class="w-full py-3 rounded-lg bg-[#C77D87] text-white text-sm font-medium hover:bg-[#B26772] transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
        >
          {{ loading ? 'Generating Instructions...' : 'Send Reset Link' }}
        </button>
      </form>

      <div class="pt-4 border-t border-[#F0E4E2] text-center text-xs text-[#726161]">
        Remember your password?
        <router-link to="/login" class="font-semibold text-[#AD626D] hover:underline ml-1">
          Back to Login
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import authService from '@/services/authService';
import { useToastStore } from '@/stores/toastStore';

const router = useRouter();
const toast = useToastStore();

const email = ref('');
const loading = ref(false);
const successMsg = ref('');
const resetToken = ref('');
const newPassword = ref('');
const newPasswordConfirmation = ref('');

const handleForgotPassword = async () => {
  loading.value = true;
  try {
    const res = await authService.forgotPassword({ email: email.value });
    if (res.success) {
      successMsg.value = res.message;
      resetToken.value = res.data?.reset_token || '';
      toast.success(res.message);
    }
  } catch (err) {
    toast.error(err.response?.data?.message || 'Could not process request.');
  } finally {
    loading.value = false;
  }
};

const handleResetPassword = async () => {
  if (newPassword.value !== newPasswordConfirmation.value) {
    toast.error('Passwords do not match.');
    return;
  }
  try {
    const res = await authService.resetPassword({
      email: email.value,
      password: newPassword.value,
      password_confirmation: newPasswordConfirmation.value,
    });
    if (res.success) {
      toast.success(res.message);
      router.push('/login');
    }
  } catch (err) {
    toast.error(err.response?.data?.message || 'Reset failed.');
  }
};
</script>
