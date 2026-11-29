<template>
  <div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-card rounded-xl p-8 sm:p-10 border border-border shadow-sm space-y-6">
      
      <div class="text-center">
        <span class="w-10 h-10 rounded-full bg-secondary inline-flex items-center justify-center text-lg font-bold text-foreground mb-2">
          S
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold text-foreground">
          Join SafeCell
        </h1>
        <p class="text-xs text-muted-foreground mt-1">Create an account to unlock member benefits and order tracking.</p>
      </div>

      <form @submit.prevent="handleRegister" class="space-y-4 text-xs">
        <div>
          <label class="block font-bold text-foreground mb-1">Full Name *</label>
          <input
            v-model="form.name"
            type="text"
            required
            placeholder="Aarav Sharma"
            class="w-full p-3 bg-card border border-border rounded-lg text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
          />
        </div>

        <div>
          <label class="block font-bold text-foreground mb-1">Email Address *</label>
          <input
            v-model="form.email"
            type="email"
            required
            placeholder="aarav@example.com"
            class="w-full p-3 bg-card border border-border rounded-lg text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
          />
        </div>

        <div>
          <label class="block font-bold text-foreground mb-1">Phone Number (Optional)</label>
          <input
            v-model="form.phone"
            type="tel"
            placeholder="+91 98765 43210"
            class="w-full p-3 bg-card border border-border rounded-lg text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
          />
        </div>

        <div>
          <label class="block font-bold text-foreground mb-1">Password (Min 6 chars) *</label>
          <input
            v-model="form.password"
            type="password"
            required
            minlength="6"
            placeholder="••••••••"
            class="w-full p-3 bg-card border border-border rounded-lg text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
          />
        </div>

        <div>
          <label class="block font-bold text-foreground mb-1">Confirm Password *</label>
          <input
            v-model="form.password_confirmation"
            type="password"
            required
            minlength="6"
            placeholder="••••••••"
            class="w-full p-3 bg-card border border-border rounded-lg text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
          />
        </div>

        <button
          type="submit"
          :disabled="authStore.loading"
          class="w-full py-3.5 rounded-lg bg-primary text-primary-foreground font-bold text-sm hover:bg-primary/90 transition shadow-sm disabled:opacity-50 mt-2"
        >
          {{ authStore.loading ? 'Creating Account...' : 'Complete Registration' }}
        </button>
      </form>

      <div class="pt-4 border-t border-border text-center text-xs text-muted-foreground">
        Already a member?
        <router-link to="/login" class="font-bold text-primary underline ml-1">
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
