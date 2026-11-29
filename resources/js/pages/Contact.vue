<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="max-w-2xl mx-auto text-center mb-12">
      <span class="text-xs uppercase tracking-[0.25em] font-semibold text-muted-foreground">Skincare Concierge</span>
      <h1 class="text-3xl sm:text-4xl font-bold text-foreground mt-2">
        Get in Touch With Us
      </h1>
      <p class="text-xs sm:text-sm text-muted-foreground mt-2">
        Have questions about your skincare routine, formulation pairing, or an existing order? Our dermatology advisors are here to assist.
      </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
      <!-- Info Left -->
      <div class="lg:col-span-5 bg-primary text-primary-foreground rounded-xl p-8 sm:p-10 space-y-8 shadow-sm">
        <div>
          <h3 class="text-xl font-bold text-primary-foreground mb-2">SafeCell Skin Science Labs</h3>
          <p class="text-xs text-primary-foreground/70 leading-relaxed">
            14th Floor, Horizon Tower, Bandra Kurla Complex (BKC), Mumbai 400051, Maharashtra, India.
          </p>
        </div>

        <div class="space-y-4 text-xs">
          <div>
            <span class="text-primary-foreground/60 block font-semibold">General & Order Support</span>
            <a href="mailto:care@safecell.com" class="text-background hover:underline font-bold text-sm">care@safecell.com</a>
          </div>
          <div>
            <span class="text-primary-foreground/60 block font-semibold">Concierge Helpline</span>
            <a href="tel:+912280007233" class="text-background hover:underline font-bold text-sm">+91 (022) 8000-SAFE</a>
          </div>
          <div>
            <span class="text-primary-foreground/60 block font-semibold">Advisory Hours</span>
            <p class="text-primary-foreground/70">Monday - Saturday • 9:00 AM – 7:00 PM IST</p>
          </div>
        </div>

        <div class="pt-6 border-t border-white/10 text-[11px] text-primary-foreground/60">
          We normally respond to formulation consultations within 2-4 business hours.
        </div>
      </div>

      <!-- Contact Form Right -->
      <div class="lg:col-span-7 bg-card rounded-xl p-8 border border-border shadow-sm">
        <div v-if="successMsg" class="bg-positive-bg border border-positive/20 text-positive p-6 rounded-xl text-center space-y-2">
          <span class="text-2xl">✓</span>
          <h4 class="font-bold text-base">Message Received!</h4>
          <p class="text-xs">{{ successMsg }}</p>
          <button @click="successMsg = ''" class="mt-4 text-xs underline font-bold">Send another message</button>
        </div>

        <form v-else @submit.prevent="handleSubmit" class="space-y-4 text-xs">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block font-semibold text-foreground mb-1">Your Name *</label>
              <input
                v-model="form.name"
                required
                type="text"
                placeholder="Aarav Sharma"
                class="w-full p-2.5 bg-card border border-border rounded-lg text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
              />
            </div>
            <div>
              <label class="block font-semibold text-foreground mb-1">Email Address *</label>
              <input
                v-model="form.email"
                required
                type="email"
                placeholder="aarav@example.com"
                class="w-full p-2.5 bg-card border border-border rounded-lg text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
              />
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block font-semibold text-foreground mb-1">Phone Number (Optional)</label>
              <input
                v-model="form.phone"
                type="tel"
                placeholder="+91 98765 43210"
                class="w-full p-2.5 bg-card border border-border rounded-lg text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
              />
            </div>
            <div>
              <label class="block font-semibold text-foreground mb-1">Topic / Subject</label>
              <input
                v-model="form.subject"
                type="text"
                placeholder="Routine recommendation, order status..."
                class="w-full p-2.5 bg-card border border-border rounded-lg text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
              />
            </div>
          </div>

          <div>
            <label class="block font-semibold text-foreground mb-1">Message *</label>
            <textarea
              v-model="form.message"
              required
              rows="5"
              placeholder="Tell us about your skin concerns or request..."
              class="w-full p-3 bg-card border border-border rounded-lg text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30 leading-relaxed"
            ></textarea>
          </div>

          <button
            type="submit"
            :disabled="submitting"
            class="px-8 py-3.5 rounded-lg bg-primary text-primary-foreground font-bold text-xs uppercase tracking-wider hover:bg-primary/90 transition shadow-sm disabled:opacity-50"
          >
            {{ submitting ? 'Sending Inquiry...' : 'Submit Inquiry' }}
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import websiteService from '@/services/websiteService';
import { useToastStore } from '@/stores/toastStore';

const toast = useToastStore();
const submitting = ref(false);
const successMsg = ref('');

const form = ref({
  name: '',
  email: '',
  phone: '',
  subject: '',
  message: '',
});

const handleSubmit = async () => {
  submitting.value = true;
  try {
    const res = await websiteService.sendContactMessage(form.value);
    if (res.success) {
      successMsg.value = res.message;
      toast.success('Your message has been sent!');
      form.value = { name: '', email: '', phone: '', subject: '', message: '' };
    }
  } catch (err) {
    toast.error('Failed to submit message.');
  } finally {
    submitting.value = false;
  }
};
</script>
