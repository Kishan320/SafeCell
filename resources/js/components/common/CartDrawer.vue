<template>
  <div v-if="cartStore.isDrawerOpen" class="fixed inset-0 z-50 overflow-hidden">
    <!-- Backdrop -->
    <div
      @click="cartStore.closeDrawer"
      class="absolute inset-0 bg-[#292323]/40 backdrop-blur-sm transition-opacity"
    ></div>

    <div class="fixed inset-y-0 right-0 max-w-full flex pl-10">
      <div class="w-screen max-w-md bg-[#FFF9F7] shadow-2xl flex flex-col justify-between">

        <!-- Header -->
        <div class="px-6 py-5 border-b border-[#F0E4E2] bg-white flex items-center justify-between">
          <div class="flex items-center gap-2.5">
            <h2 class="font-serif text-xl font-semibold text-[#292323]">Your Beauty Bag</h2>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#FDF5F3] text-[#AD626D] tabular-nums">
              {{ cartStore.itemsCount }}
            </span>
          </div>
          <button
            @click="cartStore.closeDrawer"
            aria-label="Close cart"
            class="p-1.5 rounded-lg text-[#726161] hover:text-[#292323] hover:bg-[#F9F2F0] transition-colors cursor-pointer"
          >
            <X class="w-[18px] h-[18px]" />
          </button>
        </div>

        <!-- Free Shipping Progress Indicator -->
        <div class="bg-[#FDF5F3] px-6 py-3 border-b border-[#F0E4E2]">
          <div class="flex justify-between items-center text-xs font-medium text-[#5C4E4E] mb-1.5">
            <span v-if="cartStore.freeShippingRemaining <= 0" class="text-[#26966F] font-semibold flex items-center">
              🎉 Congratulations! You unlocked Free Shipping!
            </span>
            <span v-else>
              Add <span class="font-semibold text-[#292323] tabular-nums">₹{{ cartStore.freeShippingRemaining.toFixed(2) }}</span> more for Free Delivery
            </span>
            <span class="tabular-nums text-[#726161]">₹{{ cartStore.freeShippingMin }}</span>
          </div>
          <div class="w-full bg-[#F0E4E2] h-1.5 rounded-full overflow-hidden">
            <div
              class="bg-[#C77D87] h-full rounded-full transition-all duration-500"
              :style="{ width: Math.min(100, (cartStore.subtotal / cartStore.freeShippingMin) * 100) + '%' }"
            ></div>
          </div>
        </div>

        <!-- Bag Items List -->
        <div class="flex-1 overflow-y-auto px-6 py-5 space-y-4">
          <div v-if="cartStore.items.length === 0" class="text-center py-14 px-6 rounded-xl border border-dashed border-[#E6D6D3] bg-white">
            <div class="w-12 h-12 mx-auto rounded-full bg-[#F9F2F0] flex items-center justify-center text-[#C77D87] mb-4">
              <ShoppingBag class="w-5 h-5" />
            </div>
            <h3 class="font-serif text-lg font-semibold text-[#292323]">Your bag is empty</h3>
            <p class="text-xs text-[#726161] mt-1 max-w-xs mx-auto leading-relaxed">
              Explore our cellular skincare essentials and add your everyday rituals.
            </p>
            <router-link
              to="/shop"
              @click="cartStore.closeDrawer"
              class="mt-6 inline-block px-5 py-2.5 rounded-lg bg-[#C77D87] text-white text-sm font-medium hover:bg-[#B26772] transition-colors"
            >
              Start Shopping
            </router-link>
          </div>

          <div
            v-for="item in cartStore.items"
            :key="item.id"
            class="flex items-start gap-4 bg-white p-3.5 rounded-xl border border-[#F0E4E2] transition-all duration-200 hover:shadow-sm"
          >
            <!-- Thumbnail -->
            <div class="w-16 h-16 rounded-lg bg-[#F9F2F0] flex-shrink-0 flex items-center justify-center p-1 overflow-hidden border border-[#F6ECEA]">
              <img :src="item.image" :alt="item.name" class="max-h-full max-w-full object-contain" />
            </div>

            <!-- Details -->
            <div class="flex-1 min-w-0">
              <h4 class="text-sm font-semibold text-[#292323] truncate">
                {{ item.name }}
              </h4>
              <p v-if="item.variant_name" class="text-[11px] text-[#726161] mt-0.5">
                Size: {{ item.variant_name }}
              </p>
              <p class="text-xs font-medium text-[#5C4E4E] mt-0.5 tabular-nums">
                {{ item.formatted_price }}
              </p>

              <!-- Quantity Controls -->
              <div class="flex items-center gap-3 mt-2.5">
                <div class="inline-flex items-center rounded-lg border border-[#E4D3CF] bg-white">
                  <button
                    @click="cartStore.updateQuantity(item.id, item.quantity - 1)"
                    aria-label="Decrease quantity"
                    class="w-7 h-7 flex items-center justify-center text-[#292323] hover:bg-[#F9F2F0] transition-colors cursor-pointer"
                  >
                    <Minus class="w-3.5 h-3.5" />
                  </button>
                  <span class="w-8 text-center text-sm font-medium text-[#292323] tabular-nums">{{ item.quantity }}</span>
                  <button
                    @click="cartStore.updateQuantity(item.id, item.quantity + 1)"
                    aria-label="Increase quantity"
                    class="w-7 h-7 flex items-center justify-center text-[#292323] hover:bg-[#F9F2F0] transition-colors cursor-pointer"
                  >
                    <Plus class="w-3.5 h-3.5" />
                  </button>
                </div>

                <button
                  @click="cartStore.removeItem(item.id)"
                  aria-label="Remove item"
                  class="inline-flex items-center gap-1 text-[11px] font-medium text-[#8B7B7B] hover:text-[#DC5656] transition-colors cursor-pointer"
                >
                  <Trash2 class="w-3.5 h-3.5" />
                  Remove
                </button>
              </div>
            </div>

            <!-- Subtotal -->
            <div class="text-right flex-shrink-0">
              <span class="text-sm font-semibold text-[#292323] tabular-nums">
                {{ item.formatted_subtotal }}
              </span>
            </div>
          </div>
        </div>

        <!-- Footer Checkout Section -->
        <div v-if="cartStore.items.length > 0" class="px-6 py-5 bg-white border-t border-[#F0E4E2] space-y-4">
          <div class="space-y-2.5 text-sm">
            <div class="flex items-center justify-between text-[#5C4E4E]">
              <span>Subtotal</span>
              <span class="font-medium text-[#292323] tabular-nums">{{ cartStore.formattedSubtotal }}</span>
            </div>
            <div class="flex items-center justify-between text-[#5C4E4E]">
              <span>Estimated Shipping</span>
              <span class="font-medium text-[#292323] tabular-nums">{{ cartStore.formattedShippingFee }}</span>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-[#F0E4E2]">
              <span class="text-sm font-semibold text-[#292323]">Total Amount</span>
              <span class="text-lg font-semibold text-[#292323] tabular-nums">{{ cartStore.formattedTotal }}</span>
            </div>
          </div>

          <div class="space-y-2.5 pt-1">
            <router-link
              to="/checkout"
              @click="cartStore.closeDrawer"
              class="w-full block text-center py-3 rounded-lg bg-[#292323] text-white font-medium text-sm hover:bg-[#3F3636] transition-colors"
            >
              Checkout Now • {{ cartStore.formattedTotal }}
            </router-link>

            <router-link
              to="/cart"
              @click="cartStore.closeDrawer"
              class="w-full block text-center py-2 text-[#726161] hover:text-[#B26772] text-xs font-medium underline underline-offset-2 transition-colors"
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
import { Minus, Plus, ShoppingBag, Trash2, X } from 'lucide-vue-next';

const cartStore = useCartStore();
</script>
