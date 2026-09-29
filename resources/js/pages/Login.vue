<template>
  <div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-3xl p-8 sm:p-10 border border-stone-200 shadow-xl space-y-6">
      
      <div class="text-center">
        <span class="w-10 h-10 rounded-full bg-[#EBC8C5] inline-flex items-center justify-center font-serif text-lg font-bold text-stone-900 mb-2">
          S
        </span>
        <h1 class="font-serif text-2xl sm:text-3xl font-bold text-stone-900">
          Welcome to SafeCell
        </h1>
        <p class="text-xs text-stone-500 mt-1">Sign in to manage your orders, rituals, and addresses.</p>
      </div>

      <!-- Quick Demo Credentials Hint -->
      <div class="bg-[#FAF7F2] p-3 rounded-xl border border-stone-200 text-[11px] text-stone-600 space-y-1">
        <div class="flex justify-between items-center">
          <span class="font-bold text-stone-900">Customer Demo:</span>
          <button @click="fillCustomer" type="button" class="text-xs text-stone-900 font-bold underline">Auto-fill</button>
        </div>
        <p>customer@safecell.com / password</p>
        <div class="flex justify-between items-center pt-1 border-t border-stone-200">
          <span class="font-bold text-stone-900">Admin Demo:</span>
          <button @click="fillAdmin" type="button" class="text-xs text-stone-900 font-bold underline">Auto-fill</button>
        </div>
        <p>admin@safecell.com / password</p>
      </div>

      <form @submit.prevent="handleLogin" class="space-y-4 text-xs">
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

        <div>
          <div class="flex justify-between items-center mb-1">
            <label class="font-bold text-stone-700">Password</label>
            <router-link to="/forgot-password" class="text-stone-500 hover:text-stone-900 underline text-[11px]">
              Forgot password?
            </router-link>
          </div>
          <input
            v-model="password"
            type="password"
            required
            placeholder="••••••••"
            class="w-full p-3 bg-[#FAF7F2] border border-stone-300 rounded-xl outline-none focus:border-stone-900 text-sm"
          />
        </div>

        <button
          type="submit"
          :disabled="authStore.loading"
          class="w-full py-3.5 rounded-full bg-stone-900 text-white font-bold text-sm hover:bg-black transition shadow-lg disabled:bg-stone-400 mt-2"
        >
          {{ authStore.loading ? 'Authenticating...' : 'Sign In' }}
        </button>
      </form>

      <div class="pt-4 border-t border-stone-100 text-center text-xs text-stone-600">
        New to SafeCell?
        <router-link to="/register" class="font-bold text-stone-900 underline ml-1">
          Create an Account
        </router-link>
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
