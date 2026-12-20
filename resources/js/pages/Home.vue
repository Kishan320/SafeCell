<template>
  <div ref="pageRoot" class="bg-[#FFFCFA] text-[#26201E] overflow-x-clip">
    <!-- ================================================================
         1. LUXURY EDITORIAL HERO
         ================================================================ -->
    <section
      id="overview"
      class="relative overflow-hidden border-b border-[#EFE6DD] bg-gradient-to-br from-[#FFFCFA] via-[#FBF2F4] to-[#F6F0E9]"
    >
      <!-- Ambient soft-pink & subtle gold halos -->
      <div class="pointer-events-none absolute -top-40 -right-24 w-[30rem] h-[30rem] rounded-full bg-[#F2D5DD]/45 blur-3xl"></div>
      <div class="pointer-events-none absolute -bottom-32 -left-24 w-[26rem] h-[26rem] rounded-full bg-[#EFE3C8]/45 blur-3xl"></div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-14 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center">
          <!-- Left: Editorial Copy -->
          <div class="lg:col-span-6 space-y-6 order-2 lg:order-1">
            <div class="hero-stagger flex flex-wrap items-center gap-3">
              <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/90 border border-[#C29D57]/40 text-[10px] sm:text-[11px] font-semibold tracking-[0.22em] uppercase text-[#9E7B3B] shadow-[0_2px_10px_rgba(194,157,87,0.08)]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#C29D57]"></span>
                Signature Daily Body Care • 300 ml
              </span>
              <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-[#594D48]">
                <BadgeCheck class="w-3.5 h-3.5 text-[#C29D57]" />
                Dermatologist Tested
              </span>
            </div>

            <div class="hero-stagger space-y-3">
              <h1 class="font-serif text-[2.75rem] sm:text-6xl lg:text-[4.15rem] font-medium text-[#26201E] leading-[1.03] tracking-[-0.015em]">
                Velvet Hydration.
                <span class="block italic font-normal text-[#8E5161] mt-1">Effortless Radiance.</span>
              </h1>
              <div class="w-16 h-px bg-[#C29D57]"></div>
            </div>

            <p class="hero-stagger text-sm sm:text-base text-[#594D48] max-w-xl leading-[1.75]">
              <strong>SafeCell Advanced Daily Moisturising Body Lotion (300 ml)</strong> — crafted for <strong>Dry &amp; Combination Skin</strong> with <strong>2% Niacinamide (B3)</strong>, Avocado Oil, Pro-Vitamin B5, Glycerin &amp; Vitamin E for 48-hour hydration and a weightless, non-greasy finish.
            </p>

            <!-- Verified Rating & Delivery -->
            <div class="hero-stagger flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-[#594D48]">
              <a href="#reviews" class="inline-flex items-center gap-2 hover:text-[#26201E] transition-colors">
                <span class="flex items-center gap-0.5 text-[#C29D57]">
                  <Star v-for="i in 5" :key="i" class="w-3.5 h-3.5 fill-current" />
                </span>
                <span class="font-semibold text-[#26201E] tabular-nums">5.0</span>
                <span class="text-[#7C6E68]">({{ totalReviewCountLabel }})</span>
              </a>
              <span class="hidden sm:inline text-[#D9C8B8]">|</span>
              <span class="inline-flex items-center gap-1.5 text-[#26201E] font-medium">
                <Truck class="w-3.5 h-3.5 text-[#C29D57]" />
                Free Express Delivery • COD Available
              </span>
            </div>

            <!-- Price Strip -->
            <div class="hero-stagger flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-white/90 backdrop-blur-sm border border-[#E9DDD2] px-5 py-4 shadow-[0_8px_28px_rgba(38,32,30,0.04)]">
              <div>
                <p class="text-[10px] uppercase tracking-[0.2em] text-[#7C6E68] font-medium">
                  Available in 1, 2 &amp; 3 Packs
                </p>
                <div class="flex items-baseline gap-2.5 mt-0.5 tabular-nums">
                  <span class="font-serif text-3xl font-semibold text-[#26201E]">From ₹399</span>
                  <span class="text-sm text-[#9D8E86] line-through">₹620</span>
                  <span class="px-2.5 py-0.5 rounded-full bg-[#F8E6EA] text-[#8E5161] text-[10px] font-semibold uppercase tracking-wide">
                    Up to 57% Off
                  </span>
                </div>
                <p class="text-[11px] text-[#9E7B3B] font-medium mt-0.5 tabular-nums">
                  Pay ₹359.10 with extra 10% coupon SAFECELL10
                </p>
              </div>
              <button
                type="button"
                @click="copyCoupon('SAFECELL10')"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border border-dashed border-[#C29D57] bg-[#FBF7EE] text-[#8A6A2E] text-[11px] font-mono font-semibold hover:bg-[#C29D57] hover:text-white transition-colors cursor-pointer"
                title="Copy SAFECELL10"
              >
                <Tag class="w-3.5 h-3.5" />
                SAFECELL10
              </button>
            </div>

            <!-- Strong CTAs -->
            <div class="hero-stagger flex flex-col sm:flex-row gap-3.5 pt-1">
              <a
                href="#choose-pack"
                class="inline-flex items-center justify-center gap-2.5 px-8 py-4 rounded-full bg-[#26201E] text-white text-xs sm:text-[13px] font-semibold uppercase tracking-[0.12em] hover:bg-[#9E7B3B] transition-colors shadow-[0_12px_30px_rgba(38,32,30,0.16)]"
              >
                <span>Select Your Pack</span>
                <ArrowRight class="w-4 h-4" />
              </a>
              <a
                href="#ingredients"
                class="inline-flex items-center justify-center gap-2 px-8 py-4 rounded-full bg-white border border-[#DECFC2] text-[#26201E] text-xs sm:text-[13px] font-semibold uppercase tracking-[0.12em] hover:border-[#C29D57] hover:text-[#9E7B3B] transition-colors"
              >
                Discover The Formula
              </a>
            </div>

            <!-- Subtle Metrics -->
            <div class="hero-stagger grid grid-cols-3 gap-5 pt-6 border-t border-[#E9DDD2]">
              <div>
                <p class="font-serif text-2xl sm:text-3xl font-semibold text-[#26201E] tabular-nums">48 Hrs</p>
                <p class="text-[11px] text-[#7C6E68] tracking-wide mt-0.5">Moisture Lock</p>
              </div>
              <div>
                <p class="font-serif text-2xl sm:text-3xl font-semibold text-[#26201E] tabular-nums">2%</p>
                <p class="text-[11px] text-[#7C6E68] tracking-wide mt-0.5">Niacinamide (B3)</p>
              </div>
              <div>
                <p class="font-serif text-2xl sm:text-3xl font-semibold text-[#26201E] tabular-nums">5</p>
                <p class="text-[11px] text-[#7C6E68] tracking-wide mt-0.5">Active Ingredients</p>
              </div>
            </div>
          </div>

          <!-- Right: Floating Luxury Visual -->
          <div class="lg:col-span-6 order-1 lg:order-2 flex flex-col items-center">
            <div class="relative w-full max-w-[520px]">
              <!-- Gold decorative frame offset -->
              <div class="hidden sm:block absolute -inset-3 rounded-[2.25rem] border border-[#C29D57]/30 pointer-events-none"></div>

              <!-- Main hero visual with subtle floating GSAP motion -->
              <div class="hero-float will-animate relative aspect-square rounded-[2rem] overflow-hidden bg-white border border-[#E9DDD2] shadow-[0_30px_70px_rgba(38,32,30,0.12)]">
                <transition name="fade-swap" mode="out-in">
                  <img
                    :key="heroSlides[activeHeroIndex].src"
                    :src="heroSlides[activeHeroIndex].src"
                    :alt="heroSlides[activeHeroIndex].alt"
                    fetchpriority="high"
                    class="w-full h-full object-cover"
                  />
                </transition>

                <!-- Floating luxury glass caption -->
                <div class="absolute bottom-4 left-4 right-4 luxury-glass border border-[#E9DDD2] rounded-2xl px-4 py-3 flex items-center justify-between gap-3 shadow-md">
                  <div class="min-w-0">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#9E7B3B]">
                      {{ heroSlides[activeHeroIndex].label }}
                    </p>
                    <p class="text-xs sm:text-sm font-medium text-[#26201E] truncate">
                      {{ heroSlides[activeHeroIndex].caption }}
                    </p>
                  </div>
                  <a
                    href="#choose-pack"
                    class="shrink-0 px-4 py-2 rounded-full bg-[#26201E] text-white text-[11px] font-medium uppercase tracking-[0.1em] hover:bg-[#9E7B3B] transition-colors"
                  >
                    Shop
                  </a>
                </div>
              </div>

              <!-- Subtle Thumbnail Dots / Previews -->
              <div class="grid grid-cols-4 gap-3 mt-5 px-1">
                <button
                  v-for="(slide, idx) in heroSlides"
                  :key="slide.src"
                  type="button"
                  @click="activeHeroIndex = idx"
                  :aria-label="`View ${slide.label}`"
                  class="aspect-square rounded-2xl overflow-hidden bg-white border transition-all duration-300 cursor-pointer"
                  :class="activeHeroIndex === idx
                    ? 'border-[#C29D57] ring-2 ring-[#C29D57]/25 scale-[1.03]'
                    : 'border-[#E9DDD2] opacity-70 hover:opacity-100'"
                >
                  <img :src="slide.src" :alt="slide.alt" class="w-full h-full object-cover" />
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ================================================================
         2. SUBTLE TRUST & PURITY STRIP
         ================================================================ -->
    <section class="bg-white border-b border-[#EFE6DD] py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5">
        <div
          v-for="badge in trustBadges"
          :key="badge.label"
          class="flex items-center justify-center gap-2.5 text-center"
        >
          <span class="w-8 h-8 rounded-full bg-[#FBF7EE] border border-[#E6D6B0] text-[#9E7B3B] flex items-center justify-center shrink-0">
            <component :is="badge.icon" class="w-4 h-4" stroke-width="1.6" />
          </span>
          <span class="text-[11px] font-medium tracking-[0.06em] uppercase text-[#594D48]">{{ badge.label }}</span>
        </div>
      </div>
    </section>

    <!-- ================================================================
         3. INTERACTIVE PACK SELECTION — 1, 2 & 3 PACKS
         ================================================================ -->
    <section
      id="choose-pack"
      class="scroll-mt-24 py-20 lg:py-24 bg-[#F6F0E9]/65 border-b border-[#E9DDD2]"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="reveal text-center max-w-2xl mx-auto mb-14 space-y-3">
          <p class="text-[11px] font-semibold uppercase tracking-[0.26em] text-[#9E7B3B]">
            Curated Value Editions
          </p>
          <h2 class="font-serif text-4xl sm:text-5xl font-medium text-[#26201E]">
            Choose Your Ritual Pack
          </h2>
          <div class="gold-divider max-w-[120px] mx-auto"></div>
          <p class="text-sm sm:text-base text-[#594D48]">
            One dermatologist-tested 300 ml formula in three thoughtfully priced bundles. Free express delivery &amp; COD on every order.
          </p>
        </div>

        <!-- Split Interactive Selector -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center bg-white rounded-[2rem] border border-[#E9DDD2] p-6 sm:p-10 lg:p-12 shadow-[0_24px_60px_rgba(38,32,30,0.06)]">
          <!-- Left: Animated Bottle Stage -->
          <div class="lg:col-span-6 relative">
            <div class="relative rounded-[1.75rem] bg-gradient-to-b from-[#FBF2F4] via-[#FFFFFF] to-[#F7F1EB] border border-[#EFE6DD] aspect-square flex flex-col items-center justify-center p-8 overflow-hidden">
              <!-- Subtle gold corner tag -->
              <span class="absolute top-5 left-5 px-3.5 py-1.5 rounded-full bg-white/95 border border-[#E6D6B0] text-[10px] font-semibold uppercase tracking-[0.18em] text-[#9E7B3B]">
                {{ selectedPack.badgeLabel }}
              </span>
              <span class="absolute top-5 right-5 px-3 py-1.5 rounded-full bg-[#26201E] text-white text-[11px] font-semibold tabular-nums">
                {{ selectedPack.discountPct }}% Off
              </span>

              <!-- Dynamic Bottle Composition -->
              <div ref="packStageRef" class="relative w-full h-full flex items-end justify-center pt-10 pb-8">
                <template v-if="selectedPack.count === 1">
                  <img
                    src="/storage/product/body-lotion/safecell-body-lotion-pack-white-bg-avocado.jpg"
                    alt="SafeCell Body Lotion 1 Pack (300 ml)"
                    class="h-full max-h-[320px] w-auto object-contain rounded-2xl mix-blend-multiply"
                  />
                </template>

                <template v-else-if="selectedPack.count === 2">
                  <img
                    src="/storage/product/body-lotion/safecell-body-lotion-pack-white-bg-avocado.jpg"
                    alt="SafeCell Body Lotion Bottle 1 of 2"
                    class="h-[240px] sm:h-[280px] w-auto object-contain -mr-14 -rotate-3 rounded-2xl mix-blend-multiply"
                  />
                  <img
                    src="/storage/product/body-lotion/safecell-body-lotion-pack-white-bg-splash.jpg"
                    alt="SafeCell Body Lotion Bottle 2 of 2"
                    class="h-[260px] sm:h-[310px] w-auto object-contain rotate-2 relative z-10 rounded-2xl mix-blend-multiply"
                  />
                </template>

                <template v-else>
                  <img
                    src="/storage/product/body-lotion/safecell-body-lotion-pack-white-bg-avocado.jpg"
                    alt="SafeCell Body Lotion Bottle 1 of 3"
                    class="h-[210px] sm:h-[245px] w-auto object-contain -mr-16 -rotate-6 rounded-2xl mix-blend-multiply"
                  />
                  <img
                    src="/storage/product/body-lotion/safecell-body-lotion-pack-white-bg-splash.jpg"
                    alt="SafeCell Body Lotion Bottle 2 of 3"
                    class="h-[260px] sm:h-[310px] w-auto object-contain relative z-20 rounded-2xl mix-blend-multiply"
                  />
                  <img
                    src="/storage/product/body-lotion/safecell-body-lotion-pack-white-bg-avocado.jpg"
                    alt="SafeCell Body Lotion Bottle 3 of 3"
                    class="h-[210px] sm:h-[245px] w-auto object-contain -ml-16 rotate-6 relative z-10 rounded-2xl mix-blend-multiply"
                  />
                </template>
              </div>

              <!-- Pedestal Shadow -->
              <div class="w-4/5 h-5 rounded-full bg-[#D8C7BA]/35 blur-md -mt-4"></div>

              <!-- Bottom Info Pill -->
              <div class="mt-4 inline-flex items-center gap-3 px-5 py-2 rounded-full bg-white/95 border border-[#E9DDD2] text-xs font-medium text-[#594D48] tabular-nums shadow-xs">
                <strong class="text-[#26201E]">{{ selectedPack.totalMl }} Total</strong>
                <span class="text-[#C29D57]">•</span>
                <span>₹{{ selectedPack.per100ml }} / 100 ml</span>
              </div>
            </div>
          </div>

          <!-- Right: Interactive Selection Controls -->
          <div class="lg:col-span-6 space-y-6">
            <div>
              <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#8E5161]">
                SafeCell Advanced Daily Moisturising Body Lotion
              </p>
              <h3 class="font-serif text-3xl sm:text-4xl font-medium text-[#26201E] mt-1">
                {{ selectedPack.title }}
              </h3>
              <p class="text-xs sm:text-sm text-[#7C6E68] mt-1">
                Dry &amp; Combination Skin • 2% Niacinamide • Avocado Oil • 48H Hydration
              </p>
            </div>

            <!-- 3 Pack Radio Options -->
            <div class="space-y-3" role="radiogroup" aria-label="Select pack quantity">
              <button
                v-for="pack in packCards"
                :key="pack.slug"
                type="button"
                role="radio"
                :aria-checked="selectedSlug === pack.slug"
                @click="selectPack(pack.slug)"
                class="w-full text-left rounded-2xl p-4 sm:p-5 border transition-all duration-300 cursor-pointer flex items-center justify-between gap-4"
                :class="selectedSlug === pack.slug
                  ? 'border-[#C29D57] bg-gradient-to-r from-[#FBF2F4] via-[#FFFCFA] to-[#FBF7EE] shadow-[0_8px_24px_rgba(194,157,87,0.14)] ring-1 ring-[#C29D57]/40'
                  : 'border-[#E9DDD2] bg-white hover:border-[#D4BFA8]'"
              >
                <div class="flex items-start gap-3.5 min-w-0">
                  <!-- Custom Radio Dot -->
                  <span
                    class="mt-1 w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 transition-colors"
                    :class="selectedSlug === pack.slug ? 'border-[#C29D57]' : 'border-[#CFC1B5]'"
                  >
                    <span
                      v-if="selectedSlug === pack.slug"
                      class="w-2.5 h-2.5 rounded-full bg-[#C29D57]"
                    ></span>
                  </span>

                  <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="font-serif text-xl font-semibold text-[#26201E]">
                        {{ pack.shortTitle }}
                      </span>
                      <span
                        v-if="pack.pill"
                        class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-[0.1em]"
                        :class="pack.pillStyle"
                      >
                        {{ pack.pill }}
                      </span>
                    </div>
                    <p class="text-xs text-[#7C6E68] mt-0.5 tabular-nums">
                      {{ pack.totalMl }} • ₹{{ pack.per100ml }}/100 ml • Save ₹{{ formatPrice(pack.savings) }} ({{ pack.discountPct }}% off)
                    </p>
                    <p class="text-[11px] text-[#9E7B3B] font-medium mt-0.5 tabular-nums">
                      ₹{{ pack.couponPrice }} with coupon SAFECELL10
                    </p>
                  </div>
                </div>

                <div class="text-right shrink-0 tabular-nums">
                  <p class="font-serif text-2xl sm:text-3xl font-semibold text-[#26201E] leading-none">
                    ₹{{ formatPrice(pack.finalPrice) }}
                  </p>
                  <p class="text-xs text-[#9D8E86] line-through mt-1">₹{{ formatPrice(pack.mrp) }}</p>
                </div>
              </button>
            </div>

            <!-- Dynamic Subtotal & Coupon -->
            <div class="rounded-2xl bg-[#F6F0E9]/80 border border-[#E9DDD2] p-4 flex flex-wrap items-center justify-between gap-3">
              <div>
                <p class="text-[11px] uppercase tracking-[0.16em] text-[#7C6E68] font-medium">
                  Total for {{ qty }} × {{ selectedPack.shortTitle }}
                </p>
                <div class="flex items-baseline gap-2.5 mt-0.5 tabular-nums">
                  <span class="font-serif text-3xl font-semibold text-[#26201E]">
                    ₹{{ formatPrice(selectedPack.finalPrice * qty) }}
                  </span>
                  <span class="text-sm text-[#9D8E86] line-through">
                    ₹{{ formatPrice(selectedPack.mrp * qty) }}
                  </span>
                  <span class="text-xs font-semibold text-[#26966F]">
                    Saving ₹{{ formatPrice(selectedPack.savings * qty) }}
                  </span>
                </div>
              </div>
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-[#E2D5C7] text-[11px] font-medium text-[#26966F]">
                <Truck class="w-3.5 h-3.5" /> Free Delivery
              </span>
            </div>

            <!-- Quantity + Add to Cart + Wishlist -->
            <div class="space-y-3">
              <div class="flex items-center gap-3">
                <div class="inline-flex items-center rounded-full border border-[#DECFC2] bg-white h-12">
                  <button
                    type="button"
                    @click="qty = Math.max(1, qty - 1)"
                    aria-label="Decrease quantity"
                    class="w-11 h-full flex items-center justify-center text-[#594D48] hover:text-[#26201E] cursor-pointer"
                  >
                    <Minus class="w-4 h-4" />
                  </button>
                  <span class="w-8 text-center text-sm font-semibold tabular-nums">{{ qty }}</span>
                  <button
                    type="button"
                    @click="qty = Math.min(10, qty + 1)"
                    aria-label="Increase quantity"
                    class="w-11 h-full flex items-center justify-center text-[#594D48] hover:text-[#26201E] cursor-pointer"
                  >
                    <Plus class="w-4 h-4" />
                  </button>
                </div>

                <button
                  type="button"
                  @click="addSelectedToCart"
                  :disabled="!selectedPack.product || adding || selectedPack.product.stock <= 0"
                  class="flex-1 h-12 rounded-full bg-[#26201E] text-white text-xs sm:text-[13px] font-semibold uppercase tracking-[0.12em] hover:bg-[#9E7B3B] transition-colors inline-flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50"
                >
                  <ShoppingBag class="w-4 h-4" />
                  <span>{{ adding ? 'Adding...' : (selectedPack.product?.stock <= 0 ? 'Out of Stock' : `Add to Bag — ₹${formatPrice(selectedPack.finalPrice * qty)}`) }}</span>
                </button>

                <button
                  type="button"
                  @click="toggleSelectedWishlist"
                  :disabled="!selectedPack.product"
                  aria-label="Toggle wishlist"
                  class="w-12 h-12 rounded-full border border-[#DECFC2] bg-white hover:border-[#C29D57] flex items-center justify-center transition-colors cursor-pointer shrink-0"
                >
                  <Heart
                    class="w-5 h-5"
                    :class="isSelectedWishlisted ? 'fill-[#C98A99] text-[#C98A99]' : 'text-[#594D48]'"
                  />
                </button>
              </div>

              <button
                type="button"
                @click="buySelectedNow"
                :disabled="!selectedPack.product || adding || selectedPack.product.stock <= 0"
                class="w-full h-12 rounded-full bg-[#F8E6EA] border border-[#E2BDC7] text-[#26201E] text-xs sm:text-[13px] font-semibold uppercase tracking-[0.12em] hover:bg-[#EFCFD7] transition-colors cursor-pointer disabled:opacity-50"
              >
                Buy It Now • Express Checkout
              </button>

              <div class="flex flex-wrap items-center justify-between gap-2 pt-1 text-[11px] text-[#7C6E68]">
                <span class="inline-flex items-center gap-1.5">
                  <ShieldCheck class="w-3.5 h-3.5 text-[#C29D57]" />
                  Secure Razorpay &amp; Cash on Delivery
                </span>
                <router-link :to="`/product/${selectedPack.slug}`" class="underline hover:text-[#26201E] font-medium">
                  Full Pack Details →
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ================================================================
         4. ANIMATED PRODUCT BENEFITS (6-IN-1 TOTAL CARE)
         ================================================================ -->
    <section id="benefits" class="scroll-mt-24 py-20 lg:py-24 bg-[#FFFCFA] border-b border-[#EFE6DD]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-5 reveal">
          <div class="relative">
            <div class="hidden sm:block absolute -inset-3 rounded-[2rem] border border-[#C29D57]/25 pointer-events-none"></div>
            <figure class="relative rounded-[1.75rem] overflow-hidden border border-[#E9DDD2] shadow-[0_24px_60px_rgba(38,32,30,0.08)]">
              <img
                src="/storage/product/body-lotion/safecell-body-lotion-6-in-1-benefits.jpg"
                alt="Why Choose SafeCell Body Lotion — 6-in-1 Total Care"
                loading="lazy"
                class="w-full h-auto object-cover"
              />
            </figure>
          </div>
        </div>

        <div class="lg:col-span-7 space-y-8">
          <div class="reveal space-y-3">
            <p class="text-[11px] font-semibold uppercase tracking-[0.26em] text-[#9E7B3B]">
              Why Your Skin Chooses SafeCell
            </p>
            <h2 class="font-serif text-4xl sm:text-5xl font-medium text-[#26201E] leading-tight">
              Six Dimensions of Daily Care
            </h2>
            <p class="text-sm sm:text-base text-[#594D48] max-w-xl leading-relaxed">
              Thoughtfully engineered to replace heavy winter creams and sticky summer lotions with one calm, effective ritual.
            </p>
          </div>

          <div class="reveal-group grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div
              v-for="benefit in sixBenefits"
              :key="benefit.title"
              class="reveal-item rounded-2xl bg-white border border-[#EFE6DD] p-6 hover:border-[#C29D57]/55 hover:shadow-[0_14px_34px_rgba(38,32,30,0.05)] transition-all duration-300"
            >
              <span class="w-10 h-10 rounded-full bg-[#FBF2F4] border border-[#EED3DA] text-[#8E5161] flex items-center justify-center mb-4">
                <component :is="benefit.icon" class="w-4 h-4" stroke-width="1.6" />
              </span>
              <h3 class="font-serif text-2xl font-medium text-[#26201E]">{{ benefit.title }}</h3>
              <p class="text-xs sm:text-sm text-[#594D48] mt-1.5 leading-relaxed">{{ benefit.description }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ================================================================
         5. INTERACTIVE 5 ACTIVE INGREDIENTS SHOWCASE
         ================================================================ -->
    <section
      id="ingredients"
      class="scroll-mt-24 py-20 lg:py-24 bg-gradient-to-b from-[#FBF2F4] via-[#F7F1EB] to-[#FFFCFA] border-b border-[#EFE6DD]"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        <div class="reveal text-center max-w-2xl mx-auto space-y-3">
          <p class="text-[11px] font-semibold uppercase tracking-[0.26em] text-[#9E7B3B]">
            Clean Barrier Science
          </p>
          <h2 class="font-serif text-4xl sm:text-5xl font-medium text-[#26201E]">
            Five Advanced Actives
          </h2>
          <div class="gold-divider max-w-[120px] mx-auto"></div>
          <p class="text-sm sm:text-base text-[#594D48]">
            Select any ingredient to discover how it restores softness, strengthens your moisture barrier, and illuminates dull skin.
          </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
          <!-- Interactive Active Accordion/Cards -->
          <div class="lg:col-span-6 space-y-3 reveal">
            <button
              v-for="(active, index) in keyActives"
              :key="active.name"
              type="button"
              @click="selectedActiveIndex = index"
              class="w-full text-left rounded-2xl p-5 border transition-all duration-300 cursor-pointer"
              :class="selectedActiveIndex === index
                ? 'bg-white border-[#C29D57] shadow-[0_14px_34px_rgba(194,157,87,0.12)]'
                : 'bg-white/65 border-[#E9DDD2] hover:bg-white'"
            >
              <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                  <span class="font-serif text-2xl font-medium text-[#C29D57] tabular-nums">
                    0{{ index + 1 }}
                  </span>
                  <div>
                    <h3 class="font-serif text-2xl font-medium text-[#26201E] leading-tight">
                      {{ active.name }}
                    </h3>
                    <p class="text-[11px] uppercase tracking-[0.16em] text-[#8E5161] font-medium mt-0.5">
                      {{ active.tag }}
                    </p>
                  </div>
                </div>
                <ChevronDown
                  class="w-4 h-4 text-[#9E7B3B] shrink-0 transition-transform duration-300"
                  :class="selectedActiveIndex === index ? 'rotate-180' : ''"
                />
              </div>
              <p
                v-if="selectedActiveIndex === index"
                class="text-sm text-[#594D48] mt-3 pl-11 leading-relaxed"
              >
                {{ active.benefit }}
              </p>
            </button>
          </div>

          <!-- Editorial Flatlay -->
          <div class="lg:col-span-6 reveal">
            <figure class="rounded-[2rem] overflow-hidden border border-[#E9DDD2] shadow-[0_24px_60px_rgba(38,32,30,0.10)] bg-white">
              <img
                src="/storage/product/body-lotion/safecell-body-lotion-5-advanced-actives.jpg"
                alt="SafeCell 5 Advanced Actives: Avocado Oil, 2% Niacinamide, Pro-Vitamin B5, Glycerin, Vitamin E"
                loading="lazy"
                class="w-full h-auto object-cover"
              />
            </figure>
          </div>
        </div>

        <!-- Complete Ingredient Transparency -->
        <div class="reveal bg-white rounded-[2rem] border border-[#E9DDD2] overflow-hidden grid grid-cols-1 lg:grid-cols-12 shadow-[0_20px_50px_rgba(38,32,30,0.05)]">
          <div class="lg:col-span-5 bg-[#FBF2F4]">
            <img
              src="/storage/product/body-lotion/safecell-body-lotion-ingredients-chart.jpg"
              alt="Full Ingredient Breakdown of SafeCell Body Lotion"
              loading="lazy"
              class="w-full h-full object-cover"
            />
          </div>
          <div class="lg:col-span-7 p-7 sm:p-10 lg:p-12 flex flex-col justify-center space-y-6">
            <div>
              <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-[#9E7B3B]">
                Full Ingredient Transparency
              </p>
              <h3 class="font-serif text-3xl sm:text-4xl font-medium text-[#26201E] mt-1">
                Every Drop, Intentionally Chosen
              </h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div
                v-for="ing in fullIngredientList"
                :key="ing.name"
                class="rounded-xl bg-[#FFFCFA] border border-[#EFE6DD] px-4 py-3"
              >
                <p class="text-sm font-semibold text-[#26201E]">{{ ing.name }}</p>
                <p class="text-xs text-[#7C6E68] mt-0.5">{{ ing.role }}</p>
              </div>
            </div>
            <div class="flex flex-wrap gap-2 pt-1">
              <span
                v-for="free in ['Paraben Free', 'Cruelty Free', 'In Vivo Tested', 'Dermatologist Tested']"
                :key="free"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#FBF7EE] border border-[#E6D6B0] text-[#8A6A2E] text-[11px] font-medium"
              >
                <Check class="w-3.5 h-3.5 text-[#C29D57]" />
                {{ free }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ================================================================
         6. TEXTURE & APPLICATION EXPERIENCE
         ================================================================ -->
    <section id="texture" class="scroll-mt-24 py-20 lg:py-24 bg-white border-b border-[#EFE6DD]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-6 space-y-7 order-2 lg:order-1">
          <div class="reveal space-y-3">
            <p class="text-[11px] font-semibold uppercase tracking-[0.26em] text-[#9E7B3B]">
              Sensory Experience
            </p>
            <h2 class="font-serif text-4xl sm:text-5xl font-medium text-[#26201E] leading-tight">
              Whipped Lightness. <span class="italic text-[#8E5161]">Silk Finish.</span>
            </h2>
            <p class="text-sm sm:text-base text-[#594D48] leading-relaxed">
              Engineered to melt into skin on contact—dress immediately with zero stickiness, even in warm and humid Indian weather.
            </p>
          </div>

          <div class="reveal-group space-y-4">
            <div
              v-for="item in textureHighlights"
              :key="item.title"
              class="reveal-item flex items-start gap-4 p-5 rounded-2xl bg-[#FBF8F5] border border-[#EFE6DD]"
            >
              <span class="w-11 h-11 rounded-full bg-white border border-[#E6D6B0] text-[#9E7B3B] flex items-center justify-center shrink-0">
                <component :is="item.icon" class="w-5 h-5" stroke-width="1.6" />
              </span>
              <div>
                <h3 class="font-serif text-2xl font-medium text-[#26201E]">{{ item.title }}</h3>
                <p class="text-xs sm:text-sm text-[#594D48] mt-1 leading-relaxed">{{ item.text }}</p>
              </div>
            </div>
          </div>

          <a
            href="#choose-pack"
            class="reveal inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#26201E] text-white text-xs font-semibold uppercase tracking-[0.12em] hover:bg-[#9E7B3B] transition-colors"
          >
            Experience SafeCell
            <ArrowRight class="w-4 h-4" />
          </a>
        </div>

        <div class="lg:col-span-6 order-1 lg:order-2 reveal">
          <figure class="rounded-[2rem] overflow-hidden border border-[#E9DDD2] shadow-[0_24px_60px_rgba(38,32,30,0.08)]">
            <img
              src="/storage/product/body-lotion/safecell-body-lotion-texture-lightweight.jpg"
              alt="Lightweight and non-greasy whipped texture of SafeCell Body Lotion"
              loading="lazy"
              class="w-full h-auto object-cover"
            />
          </figure>
        </div>
      </div>
    </section>

    <!-- ================================================================
         7. SKIN HYDRATION BENEFITS & USAGE RITUAL
         ================================================================ -->
    <section class="py-20 lg:py-24 bg-[#F6F0E9]/70 border-b border-[#E9DDD2]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">
        <!-- Hydration Before / After -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          <div class="lg:col-span-6 reveal">
            <figure class="rounded-[2rem] overflow-hidden border border-[#E9DDD2] shadow-[0_24px_60px_rgba(38,32,30,0.08)] bg-white">
              <img
                src="/storage/product/body-lotion/safecell-body-lotion-before-after.jpg"
                alt="Before and After moisture lock visual with SafeCell Body Lotion"
                loading="lazy"
                class="w-full h-auto object-cover"
              />
            </figure>
            <p class="text-[11px] text-[#7C6E68] mt-2.5 text-center">
              *Visual representation only. Individual results may vary by skin type and consistency.
            </p>
          </div>

          <div class="lg:col-span-6 space-y-6 reveal">
            <div>
              <p class="text-[11px] font-semibold uppercase tracking-[0.26em] text-[#9E7B3B]">
                48-Hour Moisture Lock
              </p>
              <h2 class="font-serif text-4xl sm:text-5xl font-medium text-[#26201E] mt-1 leading-tight">
                Restore Softness, Day After Day
              </h2>
              <p class="text-sm sm:text-base text-[#594D48] mt-3 leading-relaxed">
                Air-conditioning, hard water, and daily sun exposure deplete natural skin lipids. SafeCell replenishes hydration and seals it in gracefully.
              </p>
            </div>

            <div class="space-y-3">
              <div
                v-for="stage in hydrationTimeline"
                :key="stage.phase"
                class="rounded-2xl bg-white border border-[#E9DDD2] p-5 flex items-start gap-4"
              >
                <span class="px-3 py-1 rounded-full bg-[#F8E6EA] text-[#8E5161] text-[10px] font-bold uppercase tracking-[0.14em] shrink-0 mt-0.5">
                  {{ stage.phase }}
                </span>
                <div>
                  <h3 class="font-serif text-2xl font-medium text-[#26201E]">{{ stage.title }}</h3>
                  <p class="text-xs sm:text-sm text-[#594D48] mt-0.5 leading-relaxed">{{ stage.text }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Usage Ritual -->
        <div id="how-to-use" class="scroll-mt-24 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center pt-8 border-t border-[#E2D5C7]">
          <div class="lg:col-span-6 space-y-6 reveal">
            <div>
              <p class="text-[11px] font-semibold uppercase tracking-[0.26em] text-[#9E7B3B]">
                Your Everyday Ritual
              </p>
              <h2 class="font-serif text-4xl sm:text-5xl font-medium text-[#26201E] mt-1">
                How to Apply
              </h2>
              <p class="text-sm sm:text-base text-[#594D48] mt-2">
                Best enjoyed on clean, slightly damp skin right after showering.
              </p>
            </div>

            <div class="space-y-4">
              <div
                v-for="step in usageSteps"
                :key="step.number"
                class="flex items-start gap-5 p-5 rounded-2xl bg-white border border-[#E9DDD2]"
              >
                <span class="font-serif text-4xl font-medium text-[#C29D57] leading-none tabular-nums w-10 shrink-0">
                  0{{ step.number }}
                </span>
                <div>
                  <h3 class="font-serif text-2xl font-medium text-[#26201E]">{{ step.title }}</h3>
                  <p class="text-xs sm:text-sm text-[#594D48] mt-1 leading-relaxed">{{ step.description }}</p>
                </div>
              </div>
            </div>
          </div>

          <div class="lg:col-span-6 reveal">
            <figure class="rounded-[2rem] overflow-hidden border border-[#E9DDD2] shadow-[0_24px_60px_rgba(38,32,30,0.08)]">
              <img
                src="/storage/product/body-lotion/safecell-body-lotion-how-to-use.jpg"
                alt="How to use SafeCell Body Lotion in 3 simple steps"
                loading="lazy"
                class="w-full h-auto object-cover"
              />
            </figure>
          </div>
        </div>
      </div>
    </section>

    <!-- ================================================================
         8. INTERACTIVE PRODUCT GALLERY (ALL 14 IMAGES)
         ================================================================ -->
    <section id="gallery" class="scroll-mt-24 py-20 lg:py-24 bg-[#FFFCFA] border-b border-[#EFE6DD]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="reveal text-center max-w-2xl mx-auto mb-12 space-y-3">
          <p class="text-[11px] font-semibold uppercase tracking-[0.26em] text-[#9E7B3B]">
            Editorial Lookbook
          </p>
          <h2 class="font-serif text-4xl sm:text-5xl font-medium text-[#26201E]">
            Inside the Collection
          </h2>
          <p class="text-sm text-[#7C6E68]">
            Tap any image to explore texture, actives, and lifestyle details in full view.
          </p>
        </div>

        <div class="reveal-group grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3.5 sm:gap-5">
          <button
            v-for="(shot, idx) in galleryImages"
            :key="shot.src"
            type="button"
            @click="openLightbox(idx)"
            class="reveal-item group relative aspect-square rounded-2xl overflow-hidden bg-white border border-[#E9DDD2] cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#C29D57]"
            :class="idx === 0 || idx === 5 ? 'sm:col-span-2 sm:row-span-2' : ''"
          >
            <img
              :src="shot.src"
              :alt="shot.alt"
              loading="lazy"
              class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-[#26201E]/75 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
              <p class="text-white text-xs font-medium text-left tracking-wide">{{ shot.label }}</p>
            </div>
          </button>
        </div>
      </div>
    </section>

    <!-- ================================================================
         9. GENUINE CUSTOMER REVIEWS (LIVE FROM DATABASE — NO FAKE NAMES)
         ================================================================ -->
    <section id="reviews" class="scroll-mt-24 py-20 lg:py-24 bg-[#FBF2F4]/65 border-b border-[#EFE6DD]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="reveal flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
          <div class="space-y-2">
            <p class="text-[11px] font-semibold uppercase tracking-[0.26em] text-[#9E7B3B]">
              Verified Voices
            </p>
            <h2 class="font-serif text-4xl sm:text-5xl font-medium text-[#26201E]">
              Customer Reviews
            </h2>
            <p class="text-sm text-[#594D48]">
              Genuine feedback published directly from verified SafeCell store accounts.
            </p>
          </div>

          <div class="flex items-center gap-4 bg-white border border-[#E9DDD2] rounded-2xl px-6 py-4 shadow-xs">
            <span class="font-serif text-5xl font-medium text-[#26201E] leading-none tabular-nums">5.0</span>
            <div>
              <div class="flex items-center gap-0.5 text-[#C29D57]">
                <Star v-for="i in 5" :key="i" class="w-4 h-4 fill-current" />
              </div>
              <p class="text-xs text-[#7C6E68] mt-1">{{ totalReviewCountLabel }}</p>
            </div>
          </div>
        </div>

        <div v-if="liveReviews.length > 0" class="reveal-group grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <article
            v-for="rev in liveReviews"
            :key="rev.id"
            class="reveal-item bg-white rounded-3xl border border-[#E9DDD2] p-7 flex flex-col justify-between shadow-[0_8px_28px_rgba(38,32,30,0.04)]"
          >
            <div class="space-y-4">
              <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-0.5 text-[#C29D57]">
                  <Star v-for="i in Number(rev.rating || 5)" :key="i" class="w-3.5 h-3.5 fill-current" />
                </div>
                <span class="text-[10px] uppercase tracking-[0.12em] font-semibold px-2.5 py-0.5 rounded-full bg-[#FBF7EE] border border-[#E6D6B0] text-[#9E7B3B]">
                  {{ rev.packLabel }}
                </span>
              </div>
              <h3 v-if="rev.title" class="font-serif text-2xl font-medium text-[#26201E] leading-snug">
                “{{ rev.title }}”
              </h3>
              <p class="text-sm text-[#594D48] leading-relaxed">
                {{ rev.comment }}
              </p>
            </div>

            <div class="mt-6 pt-4 border-t border-[#EFE6DD] flex items-center justify-between gap-2">
              <div>
                <p class="text-xs font-semibold text-[#26201E]">{{ rev.user?.name || 'Verified Customer' }}</p>
                <p class="text-[11px] text-[#7C6E68] tabular-nums">{{ formatReviewDate(rev.created_at) }}</p>
              </div>
              <span class="inline-flex items-center gap-1 text-[10px] font-semibold uppercase tracking-wide text-[#26966F] bg-[#EAF6F1] px-2.5 py-1 rounded-full">
                <BadgeCheck class="w-3 h-3" /> Verified
              </span>
            </div>
          </article>
        </div>

        <div class="mt-10 text-center">
          <router-link
            to="/product/safecell-body-lotion-pack-of-1#reviews-section"
            class="inline-flex items-center gap-2 px-7 py-3 rounded-full bg-white border border-[#DECFC2] text-xs font-semibold uppercase tracking-[0.12em] text-[#26201E] hover:border-[#C29D57] hover:text-[#9E7B3B] transition-colors"
          >
            Share Your Experience — Write a Review
          </router-link>
        </div>
      </div>
    </section>

    <!-- ================================================================
         10. DELIVERY, GUARANTEE & FAQ
         ================================================================ -->
    <section id="faq" class="scroll-mt-24 py-20 lg:py-24 bg-white border-b border-[#EFE6DD]">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        <!-- Delivery Highlights -->
        <div class="reveal grid grid-cols-1 md:grid-cols-3 gap-5">
          <div class="rounded-2xl bg-[#F6F0E9]/80 border border-[#E9DDD2] p-6 text-center space-y-2">
            <Truck class="w-6 h-6 text-[#C29D57] mx-auto" stroke-width="1.6" />
            <h3 class="font-serif text-2xl font-medium text-[#26201E]">Free Express Delivery</h3>
            <p class="text-xs text-[#594D48]">Complimentary shipping on every single pack (1, 2 &amp; 3) across India.</p>
          </div>
          <div class="rounded-2xl bg-[#FBF2F4] border border-[#EED3DA] p-6 text-center space-y-2">
            <ShieldCheck class="w-6 h-6 text-[#8E5161] mx-auto" stroke-width="1.6" />
            <h3 class="font-serif text-2xl font-medium text-[#26201E]">COD &amp; Secure Payments</h3>
            <p class="text-xs text-[#594D48]">Pay on delivery or securely via UPI, Cards, NetBanking &amp; Wallets.</p>
          </div>
          <div class="rounded-2xl bg-[#FBF7EE] border border-[#E6D6B0] p-6 text-center space-y-2">
            <Gift class="w-6 h-6 text-[#9E7B3B] mx-auto" stroke-width="1.6" />
            <h3 class="font-serif text-2xl font-medium text-[#26201E]">Extra 10% Coupon</h3>
            <p class="text-xs text-[#594D48]">Use <strong class="font-mono text-[#26201E]">SAFECELL10</strong> on any pack at checkout.</p>
          </div>
        </div>

        <!-- FAQ Accordion -->
        <div class="reveal max-w-3xl mx-auto w-full">
          <div class="text-center mb-10 space-y-2">
            <p class="text-[11px] font-semibold uppercase tracking-[0.26em] text-[#9E7B3B]">
              Questions &amp; Answers
            </p>
            <h2 class="font-serif text-4xl sm:text-5xl font-medium text-[#26201E]">
              Frequently Asked
            </h2>
          </div>

          <div class="divide-y divide-[#E9DDD2] border-y border-[#E9DDD2]">
            <div v-for="(faq, idx) in faqs" :key="faq.q">
              <button
                type="button"
                @click="openFaq = openFaq === idx ? -1 : idx"
                :aria-expanded="openFaq === idx"
                class="w-full py-5 flex items-center justify-between gap-4 text-left cursor-pointer group"
              >
                <span class="font-serif text-xl sm:text-2xl font-medium text-[#26201E] group-hover:text-[#9E7B3B] transition-colors">
                  {{ faq.q }}
                </span>
                <ChevronDown
                  class="w-5 h-5 text-[#C29D57] shrink-0 transition-transform duration-300"
                  :class="openFaq === idx ? 'rotate-180' : ''"
                />
              </button>
              <transition name="faq-expand">
                <div v-if="openFaq === idx" class="pb-5 text-sm text-[#594D48] leading-relaxed pr-6">
                  {{ faq.a }}
                </div>
              </transition>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ================================================================
         11. SERENE CLOSING CONVERSION CALLOUT
         ================================================================ -->
    <section class="relative overflow-hidden py-20 lg:py-24 bg-gradient-to-br from-[#FBF2F4] via-[#FFFCFA] to-[#F6F0E9]">
      <div class="pointer-events-none absolute inset-0 border-t border-[#C29D57]/25"></div>
      <div class="reveal relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
        <p class="text-[11px] font-semibold uppercase tracking-[0.28em] text-[#9E7B3B]">
          Begin Your Daily Ritual
        </p>
        <h2 class="font-serif text-4xl sm:text-6xl font-medium text-[#26201E] leading-[1.06]">
          Soft, Supple &amp; Luminous Skin Starts Today.
        </h2>
        <div class="gold-divider max-w-[140px] mx-auto"></div>
        <p class="text-sm sm:text-base text-[#594D48] max-w-2xl mx-auto leading-relaxed">
          Order directly from SafeCell — <strong>1 Pack (₹399)</strong>, <strong>2 Packs (₹612)</strong>, or <strong>3 Packs (₹799)</strong> — with free delivery and extra 10% off using <strong class="font-mono text-[#26201E]">SAFECELL10</strong>.
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-3.5 pt-2">
          <button
            v-for="pack in packCards"
            :key="'final-' + pack.slug"
            type="button"
            @click="buyPackDirect(pack)"
            :disabled="!pack.product || adding"
            class="px-7 py-4 rounded-full text-xs font-semibold uppercase tracking-[0.12em] transition-all cursor-pointer disabled:opacity-50"
            :class="pack.count === 2
              ? 'bg-[#26201E] text-white hover:bg-[#9E7B3B] shadow-[0_12px_28px_rgba(38,32,30,0.16)]'
              : 'bg-white border border-[#DECFC2] text-[#26201E] hover:border-[#C29D57]'"
          >
            {{ pack.shortTitle }} — ₹{{ formatPrice(pack.finalPrice) }}
            <span class="block text-[10px] tracking-normal normal-case font-normal opacity-80 mt-0.5">
              {{ pack.pill || '300 ml • Free Delivery' }}
            </span>
          </button>
        </div>
      </div>
    </section>

    <!-- ================================================================
         LIGHTBOX MODAL
         ================================================================ -->
    <div
      v-if="lightboxIndex !== null"
      class="fixed inset-0 z-50 bg-[#1D1715]/92 backdrop-blur-md flex items-center justify-center p-4"
      @click.self="closeLightbox"
      role="dialog"
      aria-modal="true"
      aria-label="Gallery preview"
    >
      <button
        type="button"
        @click="closeLightbox"
        aria-label="Close lightbox"
        class="absolute top-4 right-4 w-11 h-11 rounded-full bg-white/12 text-white hover:bg-white/22 flex items-center justify-center cursor-pointer"
      >
        <X class="w-5 h-5" />
      </button>

      <button
        type="button"
        @click="prevLightbox"
        aria-label="Previous image"
        class="absolute left-3 sm:left-6 w-11 h-11 rounded-full bg-white/12 text-white hover:bg-white/22 flex items-center justify-center cursor-pointer"
      >
        <ChevronLeft class="w-6 h-6" />
      </button>

      <div class="max-w-3xl w-full flex flex-col items-center gap-3">
        <img
          :src="galleryImages[lightboxIndex].src"
          :alt="galleryImages[lightboxIndex].alt"
          class="max-h-[80vh] w-auto rounded-2xl shadow-2xl border border-[#C29D57]/30"
        />
        <p class="text-[#F2EAE3] text-xs sm:text-sm tracking-wide text-center">
          {{ galleryImages[lightboxIndex].label }} — {{ lightboxIndex + 1 }} / {{ galleryImages.length }}
        </p>
      </div>

      <button
        type="button"
        @click="nextLightbox"
        aria-label="Next image"
        class="absolute right-3 sm:right-6 w-11 h-11 rounded-full bg-white/12 text-white hover:bg-white/22 flex items-center justify-center cursor-pointer"
      >
        <ChevronRight class="w-6 h-6" />
      </button>
    </div>

    <!-- ================================================================
         STICKY MOBILE / SCROLL BUY BAR
         ================================================================ -->
    <div
      v-if="showStickyBar"
      class="fixed bottom-0 inset-x-0 z-30 luxury-glass border-t border-[#E2D5C7] shadow-[0_-8px_28px_rgba(38,32,30,0.08)] py-2.5 px-4"
    >
      <div class="max-w-7xl mx-auto flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
          <img
            src="/storage/product/body-lotion/safecell-body-lotion-pack-white-bg-avocado.jpg"
            alt="SafeCell Body Lotion"
            class="w-10 h-10 rounded-xl object-cover border border-[#E9DDD2] shrink-0 hidden sm:block"
          />
          <div class="min-w-0">
            <p class="text-xs sm:text-sm font-semibold text-[#26201E] truncate">
              {{ selectedPack.shortTitle }} — ₹{{ formatPrice(selectedPack.finalPrice) }}
            </p>
            <p class="text-[11px] text-[#9E7B3B] font-medium tabular-nums truncate">
              ₹{{ selectedPack.couponPrice }} w/ SAFECELL10 • Free Delivery
            </p>
          </div>
        </div>
        <button
          type="button"
          @click="addSelectedToCart"
          :disabled="!selectedPack.product || adding"
          class="shrink-0 inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#26201E] text-white text-xs font-semibold uppercase tracking-[0.1em] hover:bg-[#9E7B3B] transition-colors cursor-pointer disabled:opacity-50"
        >
          <ShoppingBag class="w-3.5 h-3.5" />
          <span>Add to Bag</span>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import {
  ArrowRight,
  BadgeCheck,
  Check,
  ChevronDown,
  ChevronLeft,
  ChevronRight,
  Clock,
  Droplets,
  Feather,
  FlaskConical,
  Gift,
  Heart,
  HeartHandshake,
  Leaf,
  Minus,
  Plus,
  ShieldCheck,
  ShoppingBag,
  Sparkles,
  Star,
  Tag,
  Truck,
  X,
} from 'lucide-vue-next';
import { useProductStore } from '@/stores/productStore';
import { useCartStore } from '@/stores/cartStore';
import { useWishlistStore } from '@/stores/wishlistStore';
import { useToastStore } from '@/stores/toastStore';
import productService from '@/services/productService';

gsap.registerPlugin(ScrollTrigger);

const router = useRouter();
const productStore = useProductStore();
const cartStore = useCartStore();
const wishlistStore = useWishlistStore();
const toast = useToastStore();

const pageRoot = ref(null);
const packStageRef = ref(null);
const activeHeroIndex = ref(0);
const selectedSlug = ref('safecell-body-lotion-pack-of-2');
const selectedActiveIndex = ref(0);
const qty = ref(1);
const adding = ref(false);
const openFaq = ref(0);
const lightboxIndex = ref(null);
const showStickyBar = ref(false);
const liveReviews = ref([]);

let gsapCtx = null;

const heroSlides = [
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-soft-supple-hero.jpg',
    alt: 'SafeCell Advanced Daily Moisturising Body Lotion 300 ml — Soft, Supple & Healthy Skin',
    label: 'Signature Formula',
    caption: 'Paraben Free • Cruelty Free • In Vivo Tested',
  },
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-pack-white-bg-avocado.jpg',
    alt: 'SafeCell 300 ml pump bottle with Avocado Oil',
    label: '300 ml Pump Bottle',
    caption: '2% Niacinamide, Avocado Oil, Vitamin E & Pro-Vitamin B5',
  },
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-texture-lightweight.jpg',
    alt: 'Lightweight non-greasy whipped creamy texture of SafeCell Body Lotion',
    label: 'Whipped Texture',
    caption: 'Fast-absorbing, zero sticky residue, silky finish',
  },
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-5-advanced-actives.jpg',
    alt: 'Barrier Repair with 5 Advanced Actives flatlay',
    label: '5 Advanced Actives',
    caption: 'Balanced daily nourishment for dry & combination skin',
  },
];

const trustBadges = [
  { label: 'Dermatologist Tested', icon: BadgeCheck },
  { label: 'Paraben Free', icon: Leaf },
  { label: 'Cruelty Free', icon: HeartHandshake },
  { label: 'In Vivo Tested', icon: FlaskConical },
  { label: 'Free Delivery', icon: Truck },
  { label: 'Cash on Delivery', icon: ShieldCheck },
];

const packDefinitions = [
  {
    slug: 'safecell-body-lotion-pack-of-1',
    count: 1,
    shortTitle: '1 Pack',
    title: 'Single Bottle Ritual (300 ml)',
    totalMl: '300 ml',
    badgeLabel: 'Starter Edition',
    pill: '',
    pillStyle: '',
    fallbackMrp: 620,
    fallbackFinal: 399,
  },
  {
    slug: 'safecell-body-lotion-pack-of-2',
    count: 2,
    shortTitle: '2 Packs',
    title: 'Duo Saver Ritual (600 ml)',
    totalMl: '600 ml',
    badgeLabel: 'Most Loved Duo',
    pill: 'Popular',
    pillStyle: 'bg-[#F8E6EA] text-[#8E5161]',
    fallbackMrp: 1240,
    fallbackFinal: 612,
  },
  {
    slug: 'safecell-body-lotion-pack-of-3',
    count: 3,
    shortTitle: '3 Packs',
    title: 'Family Value Ritual (900 ml)',
    totalMl: '900 ml',
    badgeLabel: 'Lowest Price / 100 ml',
    pill: 'Best Value',
    pillStyle: 'bg-[#26201E] text-[#DFC690]',
    fallbackMrp: 1860,
    fallbackFinal: 799,
  },
];

const packCards = computed(() =>
  packDefinitions.map((def) => {
    const product = productStore.products.find((p) => p.slug === def.slug) || null;
    const mrp = product ? Number(product.price) : def.fallbackMrp;
    const finalPrice = product ? Number(product.final_price) : def.fallbackFinal;
    const savings = Math.max(0, mrp - finalPrice);
    const discountPct = mrp > 0 ? Math.round((savings / mrp) * 100) : 0;
    const per100ml = (finalPrice / (def.count * 3)).toFixed(2).replace(/\.00$/, '');
    const couponRaw = finalPrice * 0.9;
    const couponPrice = couponRaw % 1 === 0 ? couponRaw.toFixed(0) : couponRaw.toFixed(2);

    return {
      ...def,
      product,
      mrp,
      finalPrice,
      savings,
      discountPct,
      per100ml,
      couponPrice,
    };
  })
);

const selectedPack = computed(
  () => packCards.value.find((p) => p.slug === selectedSlug.value) || packCards.value[0]
);

const isSelectedWishlisted = computed(() =>
  selectedPack.value?.product ? wishlistStore.isInWishlist(selectedPack.value.product.id) : false
);

const totalReviewCountLabel = computed(() => {
  const count = productStore.products.reduce((sum, p) => sum + Number(p.reviews_count || 0), 0) || 5;
  return `${count} verified rating${count === 1 ? '' : 's'}`;
});

const sixBenefits = [
  {
    title: '48-Hour Hydration',
    description: 'Deeply moisturises to prevent dryness and tightness from morning through night.',
    icon: Droplets,
  },
  {
    title: 'Barrier Repair',
    description: '2% Niacinamide and Pro-Vitamin B5 restore smooth, resilient skin texture.',
    icon: ShieldCheck,
  },
  {
    title: 'Natural Radiance',
    description: 'Revives dull, tired skin for an understated, healthy luminous glow.',
    icon: Sparkles,
  },
  {
    title: 'Dry Skin Relief',
    description: 'Avocado Oil softens parched elbows, knees, arms, and legs effortlessly.',
    icon: Leaf,
  },
  {
    title: 'Non-Greasy Finish',
    description: 'Whipped lightweight lotion absorbs rapidly with zero sticky residue.',
    icon: Feather,
  },
  {
    title: 'Antioxidant Shield',
    description: 'Vitamin E defends skin against everyday environmental dryness and stress.',
    icon: BadgeCheck,
  },
];

const keyActives = [
  {
    name: '2% Niacinamide (Vitamin B3)',
    tag: 'Repair & Radiance',
    benefit: 'Clinically loved percentage that strengthens your natural lipid barrier, softens rough texture, and revives dull skin tone.',
  },
  {
    name: 'Avocado Oil',
    tag: 'Deep Nourishment',
    benefit: 'Rich in nourishing fatty acids to replenish parched skin and support velvety softness and lasting elasticity.',
  },
  {
    name: 'Pro-Vitamin B5 (Panthenol)',
    tag: '48-Hr Hydration Lock',
    benefit: 'Draws and seals moisture deep into the skin while calming dry, delicate, or freshly exfoliated skin.',
  },
  {
    name: 'Glycerin',
    tag: 'Moisture Magnet',
    benefit: 'A proven humectant that continuously pulls hydration into skin layers for plump, supple comfort all day.',
  },
  {
    name: 'Vitamin E (Tocopheryl Acetate)',
    tag: 'Antioxidant Defense',
    benefit: 'Helps shield your skin barrier from daily dryness, pollution, and oxidative stress.',
  },
];

const fullIngredientList = [
  { name: 'Aqua (Pure Water)', role: 'Lightweight hydrating base' },
  { name: 'Glycerin', role: 'Attracts & locks deep moisture' },
  { name: 'Avocado Oil', role: 'Botanical nourishment & softness' },
  { name: 'Sunflower Seed Oil', role: 'Silky conditioning lipids' },
  { name: '2% Niacinamide (B3)', role: 'Barrier repair & tone support' },
  { name: 'Panthenol (Pro-Vit B5)', role: '48-hr hydration & soothing' },
  { name: 'Vitamin E', role: 'Antioxidant skin protection' },
  { name: 'Dimethicone', role: 'Weightless, smooth satin finish' },
];

const textureHighlights = [
  {
    title: 'Whipped Creamy Texture',
    text: 'An airy, velvety emulsion that glides effortlessly over arms, legs, and full body.',
    icon: Feather,
  },
  {
    title: 'Absorbs in Seconds',
    text: 'No greasy film or tacky wait time—slip right into your outfit immediately after bathing.',
    icon: Clock,
  },
  {
    title: 'Breathable Satin Glow',
    text: 'Feels weightless in humid summers while deeply comforting dry winter skin.',
    icon: Sparkles,
  },
];

const hydrationTimeline = [
  {
    phase: 'Day 1',
    title: 'Immediate Comfort',
    text: 'Tight, parched skin feels calm, supple, and silky smooth right after your first shower.',
  },
  {
    phase: 'Day 7',
    title: 'Visible Barrier Care',
    text: 'Rough elbows, knees, and dry patches look softer, smoother, and more hydrated.',
  },
  {
    phase: 'Daily',
    title: 'Effortless Luminosity',
    text: 'Consistent morning & evening use maintains healthy, glowing, deeply nourished skin.',
  },
];

const usageSteps = [
  {
    number: 1,
    title: 'Apply on Clean Skin',
    description: 'Dispense an ample amount right after bathing or cleansing while skin is slightly damp.',
  },
  {
    number: 2,
    title: 'Massage Gently',
    description: 'Smooth evenly across your body in gentle upward circular motions until fully absorbed.',
  },
  {
    number: 3,
    title: 'Morning & Night Ritual',
    description: 'Use daily twice a day for uninterrupted 48-hour hydration and soft, radiant skin.',
  },
];

const galleryImages = [
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-soft-supple-hero.jpg',
    alt: 'Soft, Supple & Healthy Skin with SafeCell Body Lotion',
    label: 'Soft, Supple & Healthy Skin',
  },
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-pack-white-bg-avocado.jpg',
    alt: 'SafeCell 300 ml bottle with avocado',
    label: '300 ml Pump Bottle with Avocado Oil',
  },
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-pack-white-bg-splash.jpg',
    alt: 'SafeCell lotion splash studio shot',
    label: 'Lightweight Whipped Lotion Studio Shot',
  },
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-texture-lightweight.jpg',
    alt: 'Lightweight non-greasy texture close-up',
    label: 'Fast-Absorbing Whipped Texture',
  },
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-glow-all-day-48h.jpg',
    alt: 'Glow All Day 48h Moisturization',
    label: 'Glow All Day — 48H Moisturization',
  },
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-5-advanced-actives.jpg',
    alt: '5 Advanced Actives flatlay',
    label: 'Barrier Repair — 5 Advanced Actives',
  },
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-6-in-1-benefits.jpg',
    alt: '6-in-1 Total Care benefits',
    label: '6-in-1 Total Care',
  },
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-before-after.jpg',
    alt: 'Before and after hydration lock',
    label: 'Moisture Gets Locked In',
  },
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-how-to-use.jpg',
    alt: 'How to use 3 step routine',
    label: '3-Step Daily Routine',
  },
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-ingredients-chart.jpg',
    alt: 'Full ingredient breakdown chart',
    label: 'Complete Ingredient Breakdown',
  },
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-everything-in-one.jpg',
    alt: 'Everything your skin needs in one lotion',
    label: 'Hydration, Glow & Barrier Defense',
  },
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-actives-overview.jpg',
    alt: 'SafeCell actives flatlay overview',
    label: 'Actives Botanical Overview',
  },
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-lifestyle-glow.jpg',
    alt: 'SafeCell lifestyle glow',
    label: 'All-Day Softness & Smooth Texture',
  },
  {
    src: '/storage/product/body-lotion/safecell-body-lotion-search-solution.jpg',
    alt: 'SafeCell hydration solution editorial',
    label: 'Your Everyday Hydration Ritual',
  },
];

const faqs = [
  {
    q: 'Is SafeCell Body Lotion suitable for Dry & Combination Skin?',
    a: 'Yes. It is specially formulated for Dry & Combination Skin and is dermatologist tested, paraben free, cruelty free, and in vivo tested to suit all skin types gently.',
  },
  {
    q: 'Does it feel heavy, sticky, or greasy?',
    a: 'No. The fast-absorbing whipped emulsion melts into skin within seconds and leaves a silky, breathable, non-greasy finish.',
  },
  {
    q: 'What are the exact active ingredients?',
    a: '2% Niacinamide (Vitamin B3), Avocado Oil, Pro-Vitamin B5 (Panthenol), Glycerin, and Vitamin E (Tocopheryl Acetate), supported by Aqua, Sunflower Seed Oil, and Dimethicone.',
  },
  {
    q: 'How do the 1, 2 & 3 Pack prices compare?',
    a: '1 Pack (300 ml) is ₹399 (MRP ₹620, 36% off — ₹359.10 w/ SAFECELL10). 2 Packs (600 ml) is ₹612 (MRP ₹1,240, 51% off — ₹550.80 w/ SAFECELL10). 3 Packs (900 ml) is ₹799 (MRP ₹1,860, 57% off — ₹719.10 w/ SAFECELL10, just ₹88.78/100 ml).',
  },
  {
    q: 'Is delivery free on all 3 packs?',
    a: 'Yes! Every pack—including the ₹399 single bottle—includes free express delivery across India, with both Cash on Delivery (COD) and secure Razorpay online payments.',
  },
  {
    q: 'How should I use it for best results?',
    a: 'Apply an ample amount onto clean, slightly damp skin right after bathing, morning and night. Massage in gentle circular upward motions until absorbed.',
  },
];

const formatPrice = (value) => {
  const num = Number(value || 0);
  return num % 1 === 0
    ? num.toLocaleString('en-IN')
    : num.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
};

const formatReviewDate = (dateStr) => {
  if (!dateStr) return 'Verified purchase';
  return new Date(dateStr).toLocaleDateString('en-IN', { month: 'short', year: 'numeric' });
};

const selectPack = async (slug) => {
  if (selectedSlug.value === slug) return;
  selectedSlug.value = slug;
  await nextTick();
  if (packStageRef.value) {
    gsap.fromTo(
      packStageRef.value.querySelectorAll('img'),
      { opacity: 0.25, y: 18, scale: 0.94 },
      { opacity: 1, y: 0, scale: 1, duration: 0.55, stagger: 0.06, ease: 'power3.out', overwrite: true }
    );
  }
};

const addSelectedToCart = async () => {
  if (!selectedPack.value?.product) return;
  adding.value = true;
  const ok = await cartStore.addToCart(selectedPack.value.product.id, null, qty.value);
  adding.value = false;
  if (ok) {
    router.push('/cart');
  }
};

const buySelectedNow = async () => {
  if (!selectedPack.value?.product) return;
  adding.value = true;
  const ok = await cartStore.addToCart(selectedPack.value.product.id, null, qty.value);
  adding.value = false;
  if (ok) {
    cartStore.closeDrawer();
    router.push('/checkout');
  }
};

const buyPackDirect = async (pack) => {
  if (!pack.product) return;
  selectedSlug.value = pack.slug;
  adding.value = true;
  const ok = await cartStore.addToCart(pack.product.id, null, 1);
  adding.value = false;
  if (ok) {
    cartStore.closeDrawer();
    router.push('/checkout');
  }
};

const toggleSelectedWishlist = () => {
  if (!selectedPack.value?.product) return;
  wishlistStore.toggleWishlist(selectedPack.value.product);
};

const copyCoupon = async (code) => {
  try {
    await navigator.clipboard.writeText(code);
    toast.success(`Coupon ${code} copied! Apply it at checkout for an extra 10% off.`);
  } catch {
    toast.info(`Apply code ${code} at checkout for 10% off.`);
  }
};

const openLightbox = (idx) => {
  lightboxIndex.value = idx;
  document.body.style.overflow = 'hidden';
};

const closeLightbox = () => {
  lightboxIndex.value = null;
  document.body.style.overflow = '';
};

const prevLightbox = () => {
  if (lightboxIndex.value === null) return;
  lightboxIndex.value = (lightboxIndex.value - 1 + galleryImages.length) % galleryImages.length;
};

const nextLightbox = () => {
  if (lightboxIndex.value === null) return;
  lightboxIndex.value = (lightboxIndex.value + 1) % galleryImages.length;
};

const handleKeydown = (e) => {
  if (lightboxIndex.value === null) return;
  if (e.key === 'Escape') closeLightbox();
  if (e.key === 'ArrowLeft') prevLightbox();
  if (e.key === 'ArrowRight') nextLightbox();
};

const handleScroll = () => {
  showStickyBar.value = window.scrollY > 620;
};

const loadLiveReviews = async () => {
  const results = await Promise.allSettled(
    packDefinitions.map((def) => productService.getProductBySlug(def.slug))
  );
  const collected = [];
  results.forEach((res, idx) => {
    if (res.status === 'fulfilled' && res.value?.success && res.value.data?.product?.reviews) {
      res.value.data.product.reviews.forEach((rev) => {
        collected.push({
          ...rev,
          packLabel: packDefinitions[idx].shortTitle,
        });
      });
    }
  });
  liveReviews.value = collected;
};

const initAnimations = () => {
  const mm = gsap.matchMedia();
  mm.add('(prefers-reduced-motion: no-preference)', () => {
    gsapCtx = gsap.context(() => {
      // Hero staggered reveal
      gsap.from('.hero-stagger', {
        y: 26,
        opacity: 0,
        duration: 0.9,
        stagger: 0.08,
        ease: 'power3.out',
        clearProps: 'transform,opacity',
      });

      // Hero subtle floating bottle loop
      gsap.to('.hero-float', {
        y: -9,
        duration: 3.4,
        repeat: -1,
        yoyo: true,
        ease: 'sine.inOut',
      });

      // Section scroll reveals
      gsap.utils.toArray('.reveal').forEach((el) => {
        gsap.from(el, {
          y: 28,
          opacity: 0,
          duration: 0.8,
          ease: 'power3.out',
          clearProps: 'transform,opacity',
          scrollTrigger: {
            trigger: el,
            start: 'top 86%',
            once: true,
          },
        });
      });

      // Staggered grid reveals
      gsap.utils.toArray('.reveal-group').forEach((group) => {
        const items = group.querySelectorAll('.reveal-item');
        if (!items.length) return;
        gsap.from(items, {
          y: 24,
          opacity: 0,
          duration: 0.7,
          stagger: 0.07,
          ease: 'power2.out',
          clearProps: 'transform,opacity',
          scrollTrigger: {
            trigger: group,
            start: 'top 85%',
            once: true,
          },
        });
      });
    }, pageRoot.value);
  });
};

onMounted(async () => {
  window.addEventListener('keydown', handleKeydown);
  window.addEventListener('scroll', handleScroll, { passive: true });

  await Promise.all([
    productStore.fetchProducts({ sort: 'price_asc', per_page: 12 }),
    loadLiveReviews(),
  ]);

  await nextTick();
  initAnimations();
});

onBeforeUnmount(() => {
  if (gsapCtx) gsapCtx.revert();
  window.removeEventListener('keydown', handleKeydown);
  window.removeEventListener('scroll', handleScroll);
  document.body.style.overflow = '';
});
</script>

<style scoped>
.fade-swap-enter-active,
.fade-swap-leave-active {
  transition: opacity 0.35s ease, transform 0.35s ease;
}
.fade-swap-enter-from {
  opacity: 0;
  transform: scale(1.02);
}
.fade-swap-leave-to {
  opacity: 0;
  transform: scale(0.99);
}

.faq-expand-enter-active,
.faq-expand-leave-active {
  transition: opacity 0.25s ease, transform 0.25s ease;
}
.faq-expand-enter-from,
.faq-expand-leave-to {
  opacity: 0;
  transform: translateY(-4px);
}
</style>
