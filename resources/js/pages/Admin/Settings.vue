<template>
    <div class="space-y-6 max-w-4xl">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323]">Storefront Settings</h1>
                <p class="text-sm text-[#726161] mt-1">Configure global platform metadata, delivery thresholds, and contact info</p>
            </div>
        </div>

        <div v-if="loading" class="space-y-6">
            <div v-for="n in 3" :key="n" class="bg-white p-6 rounded-xl border border-[#F0E4E2] space-y-4">
                <div class="border-b border-[#F6ECEA] pb-3">
                    <div class="skeleton-wave h-4 rounded bg-[#F9F2F0] w-40"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <div class="skeleton-wave h-3 rounded bg-[#F9F2F0] w-32"></div>
                        <div class="skeleton-wave h-10 rounded-lg bg-[#F9F2F0]"></div>
                    </div>
                    <div class="space-y-1.5">
                        <div class="skeleton-wave h-3 rounded bg-[#F9F2F0] w-32"></div>
                        <div class="skeleton-wave h-10 rounded-lg bg-[#F9F2F0]"></div>
                    </div>
                </div>
            </div>
            <div class="flex justify-end">
                <div class="skeleton-wave h-10 w-36 rounded-lg bg-[#F9F2F0]"></div>
            </div>
        </div>

        <form v-else @submit.prevent="saveSettings" class="space-y-6">
            <!-- Brand & Tagline -->
            <section class="bg-white p-6 rounded-xl border border-[#F0E4E2] space-y-4">
                <div class="border-b border-[#F6ECEA] pb-3">
                    <p class="text-[11px] font-medium tracking-wide uppercase text-[#726161]">Branding</p>
                    <h3 class="font-serif text-xl font-semibold text-[#292323] mt-0.5">Brand Identity</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#726161] mb-1.5">Store Name</label>
                        <input
                            v-model="form.site_name"
                            type="text"
                            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#726161] mb-1.5">Tagline</label>
                        <input
                            v-model="form.site_tagline"
                            type="text"
                            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                        />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#726161] mb-1.5">Announcement Bar Message</label>
                    <input
                        v-model="form.announcement_text"
                        type="text"
                        placeholder="Complimentary Luxury Samples on all orders over ₹999 ✨ Free shipping worldwide"
                        class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                    />
                </div>
            </section>

            <!-- Shipping & Commercials -->
            <section class="bg-white p-6 rounded-xl border border-[#F0E4E2] space-y-4">
                <div class="border-b border-[#F6ECEA] pb-3">
                    <p class="text-[11px] font-medium tracking-wide uppercase text-[#726161]">Commercials</p>
                    <h3 class="font-serif text-xl font-semibold text-[#292323] mt-0.5">Shipping & Checkout Rules</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#726161] mb-1.5">Free Shipping Minimum (₹)</label>
                        <input
                            v-model="form.free_shipping_threshold"
                            type="number"
                            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm tabular-nums text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#726161] mb-1.5">Standard Shipping Fee (₹)</label>
                        <input
                            v-model="form.shipping_fee"
                            type="number"
                            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm tabular-nums text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                        />
                    </div>
                </div>
            </section>

            <!-- Contact & Socials -->
            <section class="bg-white p-6 rounded-xl border border-[#F0E4E2] space-y-4">
                <div class="border-b border-[#F6ECEA] pb-3">
                    <p class="text-[11px] font-medium tracking-wide uppercase text-[#726161]">Contact</p>
                    <h3 class="font-serif text-xl font-semibold text-[#292323] mt-0.5">Support & Legal Details</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#726161] mb-1.5">Support Email</label>
                        <input
                            v-model="form.contact_email"
                            type="email"
                            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#726161] mb-1.5">Helpline Phone</label>
                        <input
                            v-model="form.contact_phone"
                            type="text"
                            class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                        />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#726161] mb-1.5">Physical Address</label>
                    <textarea
                        v-model="form.contact_address"
                        rows="2"
                        class="w-full rounded-lg border border-[#E4D3CF] bg-white px-3.5 py-2.5 text-sm text-[#292323] placeholder-[#9A8989] focus:border-[#C77D87] focus:ring-2 focus:ring-[#C77D87]/20 outline-none transition"
                    ></textarea>
                </div>
            </section>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <button
                    type="submit"
                    :disabled="saving"
                    class="px-6 py-2.5 rounded-lg text-sm font-medium bg-[#C77D87] text-white hover:bg-[#B26772] transition-colors inline-flex items-center gap-2 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <Loader2 v-if="saving" class="w-4 h-4 animate-spin" />
                    <span>{{ saving ? 'Saving Changes...' : 'Save Settings' }}</span>
                </button>
            </div>
        </form>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import adminService from '@/services/adminService';
import { useToastStore } from '@/stores/toastStore';
import { Loader2 } from 'lucide-vue-next';

const toast = useToastStore();
const loading = ref(true);
const saving = ref(false);

const form = ref({
    site_name: 'SafeCell',
    site_tagline: 'Your Skin. Your Confidence. Your Everyday Ritual.',
    announcement_text: 'Complimentary Luxury Samples on all orders over ₹999 ✨ Free shipping worldwide',
    free_shipping_threshold: 999,
    shipping_fee: 99,
    contact_email: 'care@safecell.com',
    contact_phone: '+91 800-SAFECELL (723-3235)',
    contact_address: 'SafeCell Botanical Laboratories, 108 Beauty Lane, Bengaluru 560001, India',
});

async function fetchSettings() {
    loading.value = true;
    try {
        const res = await adminService.getSettings();
        if (res.data) {
            form.value = { ...form.value, ...res.data };
        }
    } catch (err) {
        toast.error('Failed to load settings');
    } finally {
        loading.value = false;
    }
}

async function saveSettings() {
    saving.value = true;
    try {
        await adminService.updateSettings(form.value);
        toast.success('Settings saved successfully');
    } catch (err) {
        toast.error('Failed to save settings');
    } finally {
        saving.value = false;
    }
}

onMounted(() => {
    fetchSettings();
});
</script>
