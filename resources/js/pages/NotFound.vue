<template>
    <div class="min-h-[60vh] flex items-center justify-center py-20 px-4">
        <div class="rounded-xl border border-dashed border-[#E6D6D3] bg-white py-14 px-6 sm:px-12 text-center max-w-md">
            <p class="font-serif text-6xl sm:text-7xl font-semibold text-[#E8BFC3] tracking-wider">404</p>
            <h1 class="font-serif text-3xl font-semibold text-[#292323] mt-4 mb-2">Page Not Found</h1>
            <p class="text-sm text-[#726161] mb-8">
                The ritual you are seeking doesn't exist or may have been moved. Let's guide you back to our curated skincare collection.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <router-link
                    to="/"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-lg text-sm font-medium bg-[#292323] text-white hover:bg-[#3F3636] transition-colors"
                >
                    Return Home
                </router-link>
                <router-link
                    to="/shop"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-lg text-sm font-medium bg-white text-[#292323] border border-[#E4D3CF] hover:border-[#C77D87] hover:text-[#B26772] transition-colors"
                >
                    Shop All
                </router-link>
            </div>
        </div>
    </div>
</template>

<script setup>
</script>
