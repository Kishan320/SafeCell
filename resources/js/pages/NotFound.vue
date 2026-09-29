<template>
    <div class="min-h-[60vh] flex items-center justify-center py-20 px-4">
        <div class="text-center max-w-md">
            <span class="text-6xl font-serif font-bold text-blush tracking-wider">404</span>
            <h1 class="font-serif text-3xl font-bold text-charcoal mt-4 mb-2">Page Not Found</h1>
            <p class="text-sm text-neutral-500 mb-8">
                The ritual you are seeking doesn't exist or may have been moved. Let's guide you back to our curated skincare collection.
            </p>
            <div class="flex items-center justify-center space-x-4">
                <router-link
                    to="/"
                    class="px-6 py-3 bg-charcoal hover:bg-neutral-800 text-white text-xs font-semibold uppercase tracking-widest rounded-full transition-colors shadow-sm"
                >
                    Return Home
                </router-link>
                <router-link
                    to="/shop"
                    class="px-6 py-3 bg-warm-ivory hover:bg-neutral-200 text-charcoal text-xs font-semibold uppercase tracking-widest rounded-full transition-colors"
                >
                    Shop All
                </router-link>
            </div>
        </div>
    </div>
</template>

<script setup>
</script>
