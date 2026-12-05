<template>
  <div class="min-h-[calc(100vh-4rem)] bg-[#FFF9F7] flex items-center justify-center px-4 py-12 sm:py-16">
    <div class="w-full max-w-lg rounded-2xl bg-white border border-[#F0E4E2] shadow-sm p-6 sm:p-10 space-y-6">

      <div class="text-center">
        <span class="w-10 h-10 rounded-full bg-[#FDF5F3] inline-flex items-center justify-center text-lg font-serif font-semibold text-[#AD626D] mb-3">
          S
        </span>
        <p class="text-[11px] font-medium tracking-[0.14em] uppercase text-[#AD626D]">Join SafeCell</p>
        <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] mt-1">
          Join SafeCell
        </h1>
        <p class="text-xs text-[#726161] mt-1.5">Create an account to unlock member benefits and order tracking.</p>
      </div>

      <form @submit.prevent="handleRegister" class="space-y-4">
        <div>
          <label class="block text-xs font-medium text-[#726161] mb-1.5">Full Name *</label>
          <input
            v-model="form.name"
            type="text"
            required
            placeholder="Aarav Sharma"
            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
          />
        </div>

        <div>
          <label class="block text-xs font-medium text-[#726161] mb-1.5">Email Address *</label>
          <input
            v-model="form.email"
            type="email"
            required
            placeholder="aarav@example.com"
            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
          />
        </div>

        <div>
          <label class="block text-xs font-medium text-[#726161] mb-1.5">Phone Number (Optional)</label>
          <input
            v-model="form.phone"
            type="tel"
            placeholder="+91 98765 43210"
            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
          />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-[#726161] mb-1.5">Password (Min 6 chars) *</label>
            <input
              v-model="form.password"
              type="password"
              required
              minlength="6"
              placeholder="••••••••"
              class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
            />
          </div>

          <div>
            <label class="block text-xs font-medium text-[#726161] mb-1.5">Confirm Password *</label>
            <input
              v-model="form.password_confirmation"
              type="password"
              required
              minlength="6"
              placeholder="••••••••"
              class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
            />
          </div>
        </div>

        <button
          type="submit"
          :disabled="authStore.loading"
          class="w-full py-3 rounded-lg bg-[#C77D87] text-white text-sm font-medium hover:bg-[#B26772] transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed mt-2"
        >
          {{ authStore.loading ? 'Creating Account...' : 'Complete Registration' }}
        </button>
      </form>

      <div class="pt-4 border-t border-[#F0E4E2] text-center text-xs text-[#726161]">
        Already a member?
        <router-link to="/login" class="font-semibold text-[#AD626D] hover:underline ml-1">
          Sign In
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/authStore';
import { useToastStore } from '@/stores/toastStore';

const router = useRouter();
const authStore = useAuthStore();
const toast = useToastStore();

const form = ref({
  name: '',
  email: '',
  phone: '',
  password: '',
  password_confirmation: '',
});

const handleRegister = async () => {
  if (form.value.password !== form.value.password_confirmation) {
    toast.error('Passwords do not match.');
    return;
  }

  const res = await authStore.register(form.value);
  if (res.success) {
    toast.success('Welcome to SafeCell, ' + res.user.name + '!');
    router.push('/');
  } else {
    toast.error(res.message || 'Registration failed.');
  }
};
</script>
