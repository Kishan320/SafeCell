<template>
  <div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-3xl p-8 sm:p-10 border border-stone-200 shadow-xl space-y-6">
      
      <div class="text-center">
        <h1 class="font-serif text-2xl font-bold text-stone-900">
          Reset Password
        </h1>
        <p class="text-xs text-stone-500 mt-1">Enter your registered email address to receive reset instructions.</p>
      </div>

      <div v-if="successMsg" class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl text-xs space-y-2">
        <p class="font-bold">Instructions Sent!</p>
        <p>{{ successMsg }}</p>
        <div v-if="resetToken" class="pt-2 border-t border-emerald-200">
          <p class="font-bold">Reset Form:</p>
          <div class="space-y-2 mt-2">
            <input
              v-model="newPassword"
              type="password"
              placeholder="New password (min 6 chars)"
              class="w-full p-2 bg-white rounded border border-emerald-300 text-xs text-stone-900"
            />
            <input
              v-model="newPasswordConfirmation"
              type="password"
              placeholder="Confirm new password"
              class="w-full p-2 bg-white rounded border border-emerald-300 text-xs text-stone-900"
            />
            <button
              @click="handleResetPassword"
              class="w-full py-2 bg-emerald-700 text-white rounded font-bold text-xs hover:bg-emerald-800"
            >
              Update Password Now
            </button>
          </div>
        </div>
      </div>

      <form v-else @submit.prevent="handleForgotPassword" class="space-y-4 text-xs">
        <div>
          <label class="block font-bold text-stone-700 mb-1">Email Address</label>
          <input
            v-model="email"
            type="email"
            required
            placeholder="your.email@example.com"
            class="w-full p-3 bg-[#FAF7F2] border border-stone-300 rounded-xl outline-none focus:border-stone-900 text-sm"
          />
        </div>

        <button
          type="submit"
          :disabled="loading"
          class="w-full py-3.5 rounded-full bg-stone-900 text-white font-bold text-sm hover:bg-black transition shadow-lg disabled:bg-stone-400"
        >
          {{ loading ? 'Generating Instructions...' : 'Send Reset Link' }}
        </button>
      </form>

      <div class="pt-4 border-t border-stone-100 text-center text-xs text-stone-600">
        Remember your password?
        <router-link to="/login" class="font-bold text-stone-900 underline ml-1">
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
