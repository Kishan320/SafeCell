<template>
  <div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-card rounded-xl p-8 sm:p-10 border border-border shadow-sm space-y-6">
      
      <div class="text-center">
        <span class="w-10 h-10 rounded-full bg-secondary inline-flex items-center justify-center text-lg font-bold text-foreground mb-2">
          S
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold text-foreground">
          Welcome to SafeCell
        </h1>
        <p class="text-xs text-muted-foreground mt-1">Sign in to manage your orders, rituals, and addresses.</p>
      </div>

      <!-- Quick Demo Credentials Hint -->
      <div class="bg-muted p-3 rounded-lg border border-border text-[11px] text-muted-foreground space-y-1">
        <div class="flex justify-between items-center">
          <span class="font-bold text-foreground">Customer Demo:</span>
          <button @click="fillCustomer" type="button" class="text-xs text-primary font-bold underline">Auto-fill</button>
        </div>
        <p>customer@safecell.com / password</p>
        <div class="flex justify-between items-center pt-1 border-t border-border">
          <span class="font-bold text-foreground">Admin Demo:</span>
          <button @click="fillAdmin" type="button" class="text-xs text-primary font-bold underline">Auto-fill</button>
        </div>
        <p>admin@safecell.com / password</p>
      </div>

      <form @submit.prevent="handleLogin" class="space-y-4 text-xs">
        <div>
          <label class="block font-bold text-foreground mb-1">Email Address</label>
          <input
            v-model="email"
            type="email"
            required
            placeholder="your.email@example.com"
            class="w-full p-3 bg-card border border-border rounded-lg text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
          />
        </div>

        <div>
          <div class="flex justify-between items-center mb-1">
            <label class="font-bold text-foreground">Password</label>
            <router-link to="/forgot-password" class="text-muted-foreground hover:text-foreground underline text-[11px]">
              Forgot password?
            </router-link>
          </div>
          <input
            v-model="password"
            type="password"
            required
            placeholder="••••••••"
            class="w-full p-3 bg-card border border-border rounded-lg text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
          />
        </div>

        <button
          type="submit"
          :disabled="authStore.loading"
          class="w-full py-3.5 rounded-lg bg-primary text-primary-foreground font-bold text-sm hover:bg-primary/90 transition shadow-sm disabled:opacity-50 mt-2"
        >
          {{ authStore.loading ? 'Authenticating...' : 'Sign In' }}
        </button>
      </form>

      <div class="pt-4 border-t border-border text-center text-xs text-muted-foreground">
        New to SafeCell?
        <router-link to="/register" class="font-bold text-primary underline ml-1">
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
