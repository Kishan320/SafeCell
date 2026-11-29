<template>
    <div class="space-y-6 max-w-4xl">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-foreground">Storefront Settings</h1>
                <p class="text-sm text-muted-foreground">Configure global platform metadata, delivery thresholds, and contact info</p>
            </div>
        </div>

        <div v-if="loading" class="p-12 text-center bg-card rounded-xl border border-border">
            <Loader2 class="w-8 h-8 animate-spin text-primary mx-auto mb-2" />
            <p class="text-sm text-muted-foreground">Loading settings...</p>
        </div>

        <form v-else @submit.prevent="saveSettings" class="space-y-6">
            <!-- Brand & Tagline -->
            <div class="bg-card p-6 rounded-xl border border-border shadow-sm space-y-4">
                <h3 class="font-bold text-lg text-foreground border-b border-border pb-3">Brand Identity</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-foreground mb-1">Store Name</label>
                        <input
                            v-model="form.site_name"
                            type="text"
                            class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-foreground mb-1">Tagline</label>
                        <input
                            v-model="form.site_tagline"
                            type="text"
                            class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                        />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-foreground mb-1">Announcement Bar Message</label>
                    <input
                        v-model="form.announcement_text"
                        type="text"
                        placeholder="Complimentary Luxury Samples on all orders over ₹999 ✨ Free shipping worldwide"
                        class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                    />
                </div>
            </div>

            <!-- Shipping & Commercials -->
            <div class="bg-card p-6 rounded-xl border border-border shadow-sm space-y-4">
                <h3 class="font-bold text-lg text-foreground border-b border-border pb-3">Shipping & Checkout Rules</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-foreground mb-1">Free Shipping Minimum (₹)</label>
                        <input
                            v-model="form.free_shipping_threshold"
                            type="number"
                            class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-foreground mb-1">Standard Shipping Fee (₹)</label>
                        <input
                            v-model="form.shipping_fee"
                            type="number"
                            class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                        />
                    </div>
                </div>
            </div>

            <!-- Contact & Socials -->
            <div class="bg-card p-6 rounded-xl border border-border shadow-sm space-y-4">
                <h3 class="font-bold text-lg text-foreground border-b border-border pb-3">Support & Legal Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-foreground mb-1">Support Email</label>
                        <input
                            v-model="form.contact_email"
                            type="email"
                            class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                        />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-foreground mb-1">Helpline Phone</label>
                        <input
                            v-model="form.contact_phone"
                            type="text"
                            class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                        />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-foreground mb-1">Physical Address</label>
                    <textarea
                        v-model="form.contact_address"
                        rows="2"
                        class="w-full px-3 py-2 text-sm bg-card border border-border rounded-lg text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/30"
                    ></textarea>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <button
                    type="submit"
                    :disabled="saving"
                    class="px-6 py-2.5 bg-primary hover:bg-primary/90 text-primary-foreground rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center space-x-2 disabled:opacity-50"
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
import { Loader2 } from '@lucide/vue';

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
        if (res.data.data) {
            form.value = { ...form.value, ...res.data.data };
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
