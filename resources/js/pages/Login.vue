<template>
  <div class="min-h-[calc(100vh-4rem)] bg-[#FFF9F7] flex items-center justify-center px-4 py-12 sm:py-16">
    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-2 bg-white rounded-2xl border border-[#F0E4E2] shadow-sm overflow-hidden">

      <!-- Branded panel -->
      <div class="hidden lg:flex flex-col justify-between bg-[#C77D87] p-10 text-white">
        <div>
          <span class="w-11 h-11 rounded-full bg-white/15 inline-flex items-center justify-center font-serif text-xl font-semibold mb-8">
            S
          </span>
          <p class="text-[11px] font-medium tracking-[0.14em] uppercase text-white/70">SafeCell Account</p>
          <h2 class="font-serif text-3xl xl:text-4xl font-semibold mt-2 leading-tight">
            Welcome back to SafeCell
          </h2>
          <p class="text-sm text-white/80 mt-3 leading-relaxed max-w-sm">
            Sign in to manage your orders, rituals, and addresses — all in one elegantly simple place.
          </p>
        </div>
        <div class="pt-8 mt-8 border-t border-white/20 space-y-2">
          <p class="text-xs text-white/70">Multi-vendor orders, tracked end to end.</p>
          <p class="text-xs text-white/70">Member rituals, coupons &amp; wishlists.</p>
        </div>
      </div>

      <!-- Form side -->
      <div class="p-6 sm:p-10 space-y-6">
        <div class="text-center lg:text-left">
          <span class="lg:hidden w-10 h-10 rounded-full bg-[#FDF5F3] inline-flex items-center justify-center text-lg font-serif font-semibold text-[#AD626D] mb-2">
            S
          </span>
          <p class="text-[11px] font-medium tracking-[0.14em] uppercase text-[#AD626D]">Sign In</p>
          <h1 class="font-serif text-3xl font-semibold text-[#292323] mt-1">
            Welcome to SafeCell
          </h1>
          <p class="text-xs text-[#726161] mt-1.5">Sign in to manage your orders, rituals, and addresses.</p>
        </div>

        <!-- Quick Demo Credentials Hint -->
        <div class="bg-[#F9F2F0] p-3.5 rounded-lg border border-[#F0E4E2] text-[11px] text-[#726161] space-y-1.5">
          <div class="flex justify-between items-center">
            <span class="font-semibold text-[#292323]">Customer Demo:</span>
            <button @click="fillCustomer" type="button" class="text-[#AD626D] font-medium underline hover:text-[#B26772] cursor-pointer">Auto-fill</button>
          </div>
          <p class="font-mono">customer@safecell.com / password</p>
          <div class="flex justify-between items-center pt-1.5 border-t border-[#F0E4E2]">
            <span class="font-semibold text-[#292323]">Admin Demo:</span>
            <button @click="fillAdmin" type="button" class="text-[#AD626D] font-medium underline hover:text-[#B26772] cursor-pointer">Auto-fill</button>
          </div>
          <p class="font-mono">admin@safecell.com / password</p>
        </div>

        <form @submit.prevent="handleLogin" class="space-y-4">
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

          <div>
            <div class="flex justify-between items-center mb-1.5">
              <label class="text-xs font-medium text-[#726161]">Password</label>
              <router-link to="/forgot-password" class="text-xs text-[#AD626D] hover:underline">
                Forgot password?
              </router-link>
            </div>
            <input
              v-model="password"
              type="password"
              required
              placeholder="••••••••"
              class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
            />
          </div>

          <button
            type="submit"
            :disabled="authStore.loading"
            class="w-full py-3 rounded-lg bg-[#C77D87] text-white text-sm font-medium hover:bg-[#B26772] transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed mt-2"
          >
            {{ authStore.loading ? 'Authenticating...' : 'Sign In' }}
          </button>
        </form>

        <div class="pt-4 border-t border-[#F0E4E2] text-center text-xs text-[#726161]">
          New to SafeCell?
          <router-link to="/register" class="font-semibold text-[#AD626D] hover:underline ml-1">
            Create an Account
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { useAuthStore } from '@/stores/authStore';
import { useToastStore } from '@/stores/toastStore';

const router = useRouter();
const route = useRoute();
const authStore = useAuthStore();
const toast = useToastStore();

const email = ref('');
const password = ref('');

const fillCustomer = () => {
  email.value = 'customer@safecell.com';
  password.value = 'password';
};

const fillAdmin = () => {
  email.value = 'admin@safecell.com';
  password.value = 'password';
};

const handleLogin = async () => {
  const result = await authStore.login({
    email: email.value,
    password: password.value,
  });

  if (result.success) {
    toast.success('Welcome back, ' + result.user.name + '!');
    if (result.user.role === 'admin' && route.query.redirect === '/admin') {
      router.push('/admin');
    } else if (result.user.role === 'admin') {
      router.push('/admin');
    } else {
      router.push(route.query.redirect || '/');
    }
  } else {
    toast.error(result.message || 'Invalid credentials.');
  }
};
</script>
