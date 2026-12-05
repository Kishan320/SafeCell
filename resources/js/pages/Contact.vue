<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
    <div class="max-w-2xl mx-auto text-center mb-12">
      <p class="text-[11px] font-medium tracking-[0.14em] uppercase text-[#AD626D]">Skincare Concierge</p>
      <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323] mt-2">
        Get in Touch With Us
      </h1>
      <p class="text-sm text-[#726161] mt-2">
        Have questions about your skincare routine, formulation pairing, or an existing order? Our dermatology advisors are here to assist.
      </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      <!-- Info Left -->
      <div class="lg:col-span-5 bg-[#292323] text-white rounded-2xl p-8 sm:p-10 space-y-8">
        <div>
          <h3 class="font-serif text-2xl font-semibold text-white mb-2">SafeCell Skin Science Labs</h3>
          <p class="text-xs text-[#EBD7D4] leading-relaxed">
            14th Floor, Horizon Tower, Bandra Kurla Complex (BKC), Mumbai 400051, Maharashtra, India.
          </p>
        </div>

        <div class="space-y-5 text-xs">
          <div>
            <span class="text-[#9A8989] block font-medium tracking-wide uppercase text-[11px] mb-1">General & Order Support</span>
            <a href="mailto:care@safecell.com" class="text-white hover:text-[#E8BFC3] underline-offset-2 hover:underline font-medium text-sm">care@safecell.com</a>
          </div>
          <div>
            <span class="text-[#9A8989] block font-medium tracking-wide uppercase text-[11px] mb-1">Concierge Helpline</span>
            <a href="tel:+912280007233" class="text-white hover:text-[#E8BFC3] underline-offset-2 hover:underline font-medium text-sm">+91 (022) 8000-SAFE</a>
          </div>
          <div>
            <span class="text-[#9A8989] block font-medium tracking-wide uppercase text-[11px] mb-1">Advisory Hours</span>
            <p class="text-[#EBD7D4]">Monday - Saturday • 9:00 AM – 7:00 PM IST</p>
          </div>
        </div>

        <div class="pt-6 border-t border-white/10 text-[11px] text-[#9A8989] leading-relaxed">
          We normally respond to formulation consultations within 2-4 business hours.
        </div>
      </div>

      <!-- Contact Form Right -->
      <div class="lg:col-span-7 bg-white rounded-2xl p-8 border border-[#F0E4E2]">
        <div
          v-if="successMsg"
          class="bg-[#EAF6F1] border border-[#CBEAD9] text-[#1E7A5A] p-6 rounded-xl text-center space-y-2"
        >
          <span class="w-10 h-10 rounded-full bg-white text-[#26966F] flex items-center justify-center mx-auto text-lg">✓</span>
          <h4 class="font-serif text-xl font-semibold">Message Received!</h4>
          <p class="text-xs">{{ successMsg }}</p>
          <button @click="successMsg = ''" class="mt-4 text-xs underline font-medium cursor-pointer">Send another message</button>
        </div>

        <form v-else @submit.prevent="handleSubmit" class="space-y-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Your Name *</label>
              <input
                v-model="form.name"
                required
                type="text"
                placeholder="Aarav Sharma"
                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
              />
            </div>
            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Email Address *</label>
              <input
                v-model="form.email"
                required
                type="email"
                placeholder="aarav@example.com"
                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
              />
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Phone Number (Optional)</label>
              <input
                v-model="form.phone"
                type="tel"
                placeholder="+91 98765 43210"
                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
              />
            </div>
            <div>
              <label class="block text-xs font-medium text-[#726161] mb-1.5">Topic / Subject</label>
              <input
                v-model="form.subject"
                type="text"
                placeholder="Routine recommendation, order status..."
                class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
              />
            </div>
          </div>

          <div>
            <label class="block text-xs font-medium text-[#726161] mb-1.5">Message *</label>
            <textarea
              v-model="form.message"
              required
              rows="5"
              placeholder="Tell us about your skin concerns or request..."
              class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition leading-relaxed"
            ></textarea>
          </div>

          <button
            type="submit"
            :disabled="submitting"
            class="px-5 py-2.5 rounded-lg text-sm font-medium bg-[#292323] text-white hover:bg-[#3F3636] transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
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
