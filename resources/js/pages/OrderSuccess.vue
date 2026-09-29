<template>
  <div class="max-w-3xl mx-auto px-4 py-16 text-center">
    <!-- Success Badge -->
    <div class="w-20 h-20 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-3xl mx-auto mb-6 shadow-sm">
      ✓
    </div>

    <span class="text-xs uppercase tracking-[0.25em] font-bold text-[#A7B5A0]">Order Confirmed</span>
    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900 mt-2">
      Thank You for Your Order!
    </h1>
    <p class="text-sm text-stone-600 mt-2 max-w-md mx-auto">
      Your cellular skincare ritual has been registered. We are preparing your fresh batch for express dispatch.
    </p>

    <!-- Order Details Box -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200 mt-8 text-left shadow-sm space-y-6">
      <div class="flex flex-wrap items-center justify-between border-b border-stone-100 pb-4 gap-2">
        <div>
          <span class="text-xs text-stone-400">Order Number</span>
          <p class="font-mono text-sm sm:text-base font-bold text-stone-900">{{ orderNumber }}</p>
        </div>
        <div>
          <span class="text-xs text-stone-400">Estimated Delivery</span>
          <p class="text-xs font-bold text-stone-900">3 - 5 Business Days</p>
        </div>
        <div>
          <span class="text-xs text-stone-400">Status</span>
          <p class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full inline-block">
            Processing
          </p>
        </div>
      </div>

      <div class="text-xs text-stone-600 space-y-2">
        <p class="font-bold text-stone-900 uppercase tracking-wider">What happens next?</p>
        <p>• A confirmation email has been dispatched with order receipt and tracking link.</p>
        <p>• Our lab specialists will quality check each bottle before hermetically packaging.</p>
        <p>• You will receive SMS alerts when your package is out for delivery.</p>
      </div>

      <div class="pt-4 border-t border-stone-100 flex flex-col sm:flex-row gap-3">
        <router-link
          to="/account/orders"
          class="flex-1 text-center py-3 rounded-full bg-stone-900 text-white text-xs font-bold hover:bg-black transition"
        >
          View in My Account →
        </router-link>
        <router-link
          to="/shop"
          class="flex-1 text-center py-3 rounded-full bg-[#FAF7F2] text-stone-800 border border-stone-300 text-xs font-bold hover:bg-white transition"
        >
          Continue Shopping
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useRoute } from 'vue-router';
const route = useRoute();
const orderNumber = route.params.orderNumber || 'SC' + Date.now().toString().slice(-6);
</script>
