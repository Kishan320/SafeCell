<template>
  <div v-if="cartStore.isDrawerOpen" class="fixed inset-0 z-50 overflow-hidden">
    <!-- Backdrop -->
    <div
      @click="cartStore.closeDrawer"
      class="absolute inset-0 bg-black/40 backdrop-blur-sm transition-opacity"
    ></div>

    <div class="fixed inset-y-0 right-0 max-w-full flex pl-10">
      <div class="w-screen max-w-md bg-background shadow-2xl flex flex-col justify-between">

        <!-- Header -->
        <div class="p-6 border-b border-border bg-card flex items-center justify-between">
          <div class="flex items-center space-x-2">
            <h2 class="text-xl font-bold text-foreground">Your Beauty Bag</h2>
            <span class="px-2 py-0.5 rounded-full bg-secondary text-secondary-foreground text-xs font-bold">
              {{ cartStore.itemsCount }}
            </span>
          </div>
          <button
            @click="cartStore.closeDrawer"
            class="p-2 text-muted-foreground hover:text-foreground transition rounded-full hover:bg-muted"
          >
            ✕
          </button>
        </div>

        <!-- Free Shipping Progress Indicator -->
        <div class="bg-muted px-6 py-3 border-b border-border">
          <div class="flex justify-between items-center text-xs font-medium text-foreground mb-1.5">
            <span v-if="cartStore.freeShippingRemaining <= 0" class="text-positive font-bold flex items-center">
              🎉 Congratulations! You unlocked Free Shipping!
            </span>
            <span v-else>
              Add <span class="font-bold text-foreground">₹{{ cartStore.freeShippingRemaining.toFixed(2) }}</span> more for Free Delivery
            </span>
            <span>₹{{ cartStore.freeShippingMin }}</span>
          </div>
          <div class="w-full bg-border h-1.5 rounded-full overflow-hidden">
            <div
              class="bg-primary h-full rounded-full transition-all duration-500"
              :style="{ width: Math.min(100, (cartStore.subtotal / cartStore.freeShippingMin) * 100) + '%' }"
            ></div>
          </div>
        </div>

        <!-- Bag Items List -->
        <div class="flex-1 overflow-y-auto p-6 space-y-4">
          <div v-if="cartStore.items.length === 0" class="text-center py-16">
            <div class="w-20 h-20 mx-auto rounded-full bg-muted flex items-center justify-center text-muted-foreground mb-4">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-foreground">Your bag is empty</h3>
            <p class="text-xs text-muted-foreground mt-1 max-w-xs mx-auto">
              Explore our cellular skincare essentials and add your everyday rituals.
            </p>
            <router-link
              to="/shop"
              @click="cartStore.closeDrawer"
              class="mt-6 inline-block px-6 py-2.5 rounded-lg bg-primary text-primary-foreground text-xs font-semibold hover:bg-primary/90 transition"
            >
              Start Shopping
            </router-link>
          </div>

          <div
            v-for="item in cartStore.items"
            :key="item.id"
            class="flex items-center space-x-4 bg-card p-3 rounded-lg border border-border shadow-sm"
          >
            <!-- Thumbnail -->
            <div class="w-16 h-16 rounded-lg bg-muted flex-shrink-0 flex items-center justify-center p-1 overflow-hidden">
              <img :src="item.image" :alt="item.name" class="max-h-full max-w-full object-contain" />
            </div>

            <!-- Details -->
            <div class="flex-1 min-w-0">
              <h4 class="text-xs sm:text-sm font-semibold text-foreground truncate">
                {{ item.name }}
              </h4>
              <p v-if="item.variant_name" class="text-[11px] text-muted-foreground">
                Size: {{ item.variant_name }}
              </p>
              <p class="text-xs font-bold text-foreground mt-1">
                {{ item.formatted_price }}
              </p>

              <!-- Quantity Controls -->
              <div class="flex items-center space-x-3 mt-2">
                <div class="flex items-center border border-border rounded-lg overflow-hidden bg-muted">
                  <button
                    @click="cartStore.updateQuantity(item.id, item.quantity - 1)"
                    class="px-2 py-0.5 text-xs text-muted-foreground hover:bg-border transition"
                  >
                    -
                  </button>
                  <span class="px-2 text-xs font-semibold text-foreground">{{ item.quantity }}</span>
                  <button
                    @click="cartStore.updateQuantity(item.id, item.quantity + 1)"
                    class="px-2 py-0.5 text-xs text-muted-foreground hover:bg-border transition"
                  >
                    +
                  </button>
                </div>

                <button
                  @click="cartStore.removeItem(item.id)"
                  class="text-[11px] text-muted-foreground hover:text-danger transition"
                >
                  Remove
                </button>
              </div>
            </div>

            <!-- Subtotal -->
            <div class="text-right flex-shrink-0">
              <span class="text-xs font-bold text-foreground">
                {{ item.formatted_subtotal }}
              </span>
            </div>
          </div>
        </div>

        <!-- Footer Checkout Section -->
        <div v-if="cartStore.items.length > 0" class="p-6 bg-card border-t border-border space-y-4">
          <div class="space-y-1.5 text-xs">
            <div class="flex justify-between text-muted-foreground">
              <span>Subtotal</span>
              <span class="font-medium text-foreground">{{ cartStore.formattedSubtotal }}</span>
            </div>
            <div class="flex justify-between text-muted-foreground">
              <span>Estimated Shipping</span>
              <span class="font-medium text-foreground">{{ cartStore.formattedShippingFee }}</span>
            </div>
            <div class="flex justify-between text-sm font-bold text-foreground pt-2 border-t border-border">
              <span>Total Amount</span>
              <span>{{ cartStore.formattedTotal }}</span>
            </div>
          </div>

          <div class="space-y-2 pt-2">
            <router-link
              to="/checkout"
              @click="cartStore.closeDrawer"
              class="w-full block text-center py-3.5 rounded-lg bg-primary text-primary-foreground font-semibold text-sm hover:bg-primary/90 transition shadow-lg"
            >
              Checkout Now • {{ cartStore.formattedTotal }}
            </router-link>

            <router-link
              to="/cart"
              @click="cartStore.closeDrawer"
              class="w-full block text-center py-2 text-muted-foreground hover:text-foreground text-xs font-medium underline"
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
