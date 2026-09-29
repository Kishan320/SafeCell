<template>
  <div v-if="cartStore.isDrawerOpen" class="fixed inset-0 z-50 overflow-hidden">
    <!-- Backdrop -->
    <div
      @click="cartStore.closeDrawer"
      class="absolute inset-0 bg-black/40 backdrop-blur-sm transition-opacity"
    ></div>

    <div class="fixed inset-y-0 right-0 max-w-full flex pl-10">
      <div class="w-screen max-w-md bg-[#FAF7F2] shadow-2xl flex flex-col justify-between">
        
        <!-- Header -->
        <div class="p-6 border-b border-stone-200 bg-white flex items-center justify-between">
          <div class="flex items-center space-x-2">
            <h2 class="font-serif text-xl font-semibold text-stone-900">Your Beauty Bag</h2>
            <span class="px-2 py-0.5 rounded-full bg-[#EBC8C5] text-stone-800 text-xs font-bold">
              {{ cartStore.itemsCount }}
            </span>
          </div>
          <button
            @click="cartStore.closeDrawer"
            class="p-2 text-stone-400 hover:text-stone-800 transition rounded-full hover:bg-stone-100"
          >
            ✕
          </button>
        </div>

        <!-- Free Shipping Progress Indicator -->
        <div class="bg-[#F2EAE0] px-6 py-3 border-b border-stone-200">
          <div class="flex justify-between items-center text-xs font-medium text-stone-700 mb-1.5">
            <span v-if="cartStore.freeShippingRemaining <= 0" class="text-emerald-700 font-bold flex items-center">
              🎉 Congratulations! You unlocked Free Shipping!
            </span>
            <span v-else>
              Add <span class="font-bold text-stone-900">₹{{ cartStore.freeShippingRemaining.toFixed(2) }}</span> more for Free Delivery
            </span>
            <span>₹{{ cartStore.freeShippingMin }}</span>
          </div>
          <div class="w-full bg-stone-300 h-1.5 rounded-full overflow-hidden">
            <div
              class="bg-[#A7B5A0] h-full rounded-full transition-all duration-500"
              :style="{ width: Math.min(100, (cartStore.subtotal / cartStore.freeShippingMin) * 100) + '%' }"
            ></div>
          </div>
        </div>

        <!-- Bag Items List -->
        <div class="flex-1 overflow-y-auto p-6 space-y-4">
          <div v-if="cartStore.items.length === 0" class="text-center py-16">
            <div class="w-20 h-20 mx-auto rounded-full bg-stone-200 flex items-center justify-center text-stone-400 mb-4">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
              </svg>
            </div>
            <h3 class="font-serif text-lg font-medium text-stone-800">Your bag is empty</h3>
            <p class="text-xs text-stone-500 mt-1 max-w-xs mx-auto">
              Explore our cellular skincare essentials and add your everyday rituals.
            </p>
            <router-link
              to="/shop"
              @click="cartStore.closeDrawer"
              class="mt-6 inline-block px-6 py-2.5 rounded-full bg-stone-900 text-white text-xs font-semibold hover:bg-black transition"
            >
              Start Shopping
            </router-link>
          </div>

          <div
            v-for="item in cartStore.items"
            :key="item.id"
            class="flex items-center space-x-4 bg-white p-3 rounded-xl border border-stone-100 shadow-sm"
          >
            <!-- Thumbnail -->
            <div class="w-16 h-16 rounded-lg bg-[#FAF7F2] flex-shrink-0 flex items-center justify-center p-1 overflow-hidden">
              <img :src="item.image" :alt="item.name" class="max-h-full max-w-full object-contain" />
            </div>

            <!-- Details -->
            <div class="flex-1 min-w-0">
              <h4 class="font-serif text-xs sm:text-sm font-semibold text-stone-900 truncate">
                {{ item.name }}
              </h4>
              <p v-if="item.variant_name" class="text-[11px] text-stone-500">
                Size: {{ item.variant_name }}
              </p>
              <p class="text-xs font-bold text-stone-900 mt-1">
                {{ item.formatted_price }}
              </p>

              <!-- Quantity Controls -->
              <div class="flex items-center space-x-3 mt-2">
                <div class="flex items-center border border-stone-200 rounded-lg overflow-hidden bg-stone-50">
                  <button
                    @click="cartStore.updateQuantity(item.id, item.quantity - 1)"
                    class="px-2 py-0.5 text-xs text-stone-600 hover:bg-stone-200 transition"
                  >
                    -
                  </button>
                  <span class="px-2 text-xs font-semibold text-stone-800">{{ item.quantity }}</span>
                  <button
                    @click="cartStore.updateQuantity(item.id, item.quantity + 1)"
                    class="px-2 py-0.5 text-xs text-stone-600 hover:bg-stone-200 transition"
                  >
                    +
                  </button>
                </div>

                <button
                  @click="cartStore.removeItem(item.id)"
                  class="text-[11px] text-stone-400 hover:text-rose-500 transition"
                >
                  Remove
                </button>
              </div>
            </div>

            <!-- Subtotal -->
            <div class="text-right flex-shrink-0">
              <span class="text-xs font-bold text-stone-900">
                {{ item.formatted_subtotal }}
              </span>
            </div>
          </div>
        </div>

        <!-- Footer Checkout Section -->
        <div v-if="cartStore.items.length > 0" class="p-6 bg-white border-t border-stone-200 space-y-4">
          <div class="space-y-1.5 text-xs">
            <div class="flex justify-between text-stone-600">
              <span>Subtotal</span>
              <span class="font-medium text-stone-900">{{ cartStore.formattedSubtotal }}</span>
            </div>
            <div class="flex justify-between text-stone-600">
              <span>Estimated Shipping</span>
              <span class="font-medium text-stone-900">{{ cartStore.formattedShippingFee }}</span>
            </div>
            <div class="flex justify-between text-sm font-bold text-stone-900 pt-2 border-t border-stone-100">
              <span>Total Amount</span>
              <span>{{ cartStore.formattedTotal }}</span>
            </div>
          </div>

          <div class="space-y-2 pt-2">
            <router-link
              to="/checkout"
              @click="cartStore.closeDrawer"
              class="w-full block text-center py-3.5 rounded-full bg-stone-900 text-white font-semibold text-sm hover:bg-black transition shadow-lg"
            >
              Checkout Now • {{ cartStore.formattedTotal }}
            </router-link>

            <router-link
              to="/cart"
              @click="cartStore.closeDrawer"
              class="w-full block text-center py-2 text-stone-600 hover:text-stone-900 text-xs font-medium underline"
            >
              View Full Shopping Bag
            </router-link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useCartStore } from '@/stores/cartStore';
const cartStore = useCartStore();
</script>
