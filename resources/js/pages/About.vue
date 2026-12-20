<template>
  <div>
    <!-- Editorial Hero -->
    <section class="bg-gradient-to-br from-[#FBF2F4] via-white to-[#F6F0E9] py-16 sm:py-20 border-b border-[#E9DDD2]">
      <div class="max-w-4xl mx-auto px-4 text-center space-y-4">
        <p class="text-[11px] font-bold tracking-[0.2em] uppercase text-[#26201E]">Rejuvenation • Protection • Purity</p>
        <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-semibold text-[#292323] leading-tight">
          Everyday Hydration, Perfected in One Bottle.
        </h1>
        <p class="text-[#5C4E4E] text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
          SafeCell Advanced Daily Moisturising Body Lotion (300 ml) is crafted to deliver deep 48-hour hydration without the heavy, sticky finish of ordinary creams.
        </p>
      </div>
    </section>

    <!-- Content Sections -->
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-16">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <div class="space-y-4">
          <p class="text-[11px] font-bold tracking-[0.18em] uppercase text-[#26201E]">Our Flagship Focus</p>
          <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#292323]">
            One Honest Formula. Zero Compromise.
          </h2>
          <p class="text-sm text-[#4A3B3F] leading-relaxed">
            Instead of crowding shelves with dozens of confusing bottles, we focused on perfecting a single everyday essential: a lightweight, whipped body lotion powered by 5 advanced actives—<strong>Avocado Oil</strong>, <strong>Niacinamide (Vitamin B3)</strong>, <strong>Pro-Vitamin B5 (Panthenol)</strong>, <strong>Glycerin</strong>, and <strong>Vitamin E</strong>.
          </p>
          <p class="text-sm text-[#4A3B3F] leading-relaxed">
            Dermatologist tested and in vivo tested, it absorbs in seconds to nourish dry skin, strengthen your protective moisture barrier, and bring out a healthy, radiant glow for every skin type.
          </p>
          <div class="pt-2">
            <router-link
              to="/#choose-pack"
              class="inline-flex items-center px-6 py-3 rounded-xl bg-[#26201E] text-white text-sm font-semibold hover:bg-[#9E7B3B] transition"
            >
              Shop Pack of 1, 2 &amp; 3 →
            </router-link>
          </div>
        </div>
        <div class="bg-white rounded-3xl overflow-hidden border border-[#E9DDD2] shadow-md">
          <img
            src="/storage/product/body-lotion/safecell-body-lotion-soft-supple-hero.jpg"
            alt="SafeCell Advanced Daily Moisturising Body Lotion"
            class="w-full h-auto object-cover"
          />
        </div>
      </div>

      <!-- 3 Clean Pillars -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-8 border-t border-[#E9DDD2]">
        <div class="bg-white p-6 rounded-2xl border border-[#E9DDD2] space-y-3">
          <span class="w-10 h-10 rounded-xl bg-[#FBF2F4] text-[#26201E] flex items-center justify-center">
            <FlaskConical class="w-5 h-5" />
          </span>
          <h3 class="font-serif text-xl font-semibold text-[#292323]">Dermatologist &amp; In Vivo Tested</h3>
          <p class="text-sm text-[#5C4E4E] leading-relaxed">
            Thoughtfully dosed with skin-loving actives that deliver lasting comfort and barrier support across all skin types.
          </p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-[#E9DDD2] space-y-3">
          <span class="w-10 h-10 rounded-xl bg-[#FBF2F4] text-[#26201E] flex items-center justify-center">
            <Leaf class="w-5 h-5" />
          </span>
          <h3 class="font-serif text-xl font-semibold text-[#292323]">Paraben Free &amp; Cruelty Free</h3>
          <p class="text-sm text-[#5C4E4E] leading-relaxed">
            Formulated cleanly without parabens and never tested on animals—gentle enough for morning and night daily care.
          </p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-[#E9DDD2] space-y-3">
          <span class="w-10 h-10 rounded-xl bg-[#FBF2F4] text-[#26201E] flex items-center justify-center">
            <Sparkles class="w-5 h-5" />
          </span>
          <h3 class="font-serif text-xl font-semibold text-[#292323]">Value Packs for Every Home</h3>
          <p class="text-sm text-[#5C4E4E] leading-relaxed">
            Available strictly in Pack of 1 (300 ml), Pack of 2 (600 ml), and Pack of 3 (900 ml) with savings up to 30% and free shipping.
          </p>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { FlaskConical, Leaf, Sparkles } from 'lucide-vue-next';
</script>
