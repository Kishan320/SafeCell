<template>
  <div class="max-w-4xl mx-auto px-4 py-16">
    <div class="bg-card rounded-xl p-8 sm:p-12 border border-border shadow-sm space-y-6 text-foreground leading-relaxed text-sm">
      <span class="text-xs uppercase tracking-[0.25em] font-semibold text-muted-foreground">Customer Care</span>
      <h1 class="text-3xl sm:text-4xl font-bold text-foreground">
        SafeCell Shipping & Delivery Policy
      </h1>

      <p class="text-xs text-muted-foreground">Last updated: November 2026</p>

      <div class="space-y-4 pt-4 border-t border-border">
        <h2 class="text-lg font-bold text-foreground">1. Free Shipping Threshold</h2>
        <p>
          SafeCell offers complimentary express doorstep shipping on all domestic orders totaling <strong>₹499 or more</strong> across all pin codes in India.
          For orders below ₹499, a nominal flat rate shipping charge of <strong>₹50</strong> is applied at checkout.
        </p>

        <h2 class="text-lg font-bold text-foreground">2. Processing & Dispatch Timelines</h2>
        <p>
          All orders placed before 2:00 PM IST Monday through Saturday are dispatched from our temperature-controlled central Mumbai warehouse within 24 hours. Orders placed on Sundays or public holidays will ship on the following business day.
        </p>

        <h2 class="text-lg font-bold text-foreground">3. Estimated Delivery Times</h2>
        <ul class="list-disc pl-5 space-y-1 text-xs">
          <li><strong>Metro Cities (Mumbai, Delhi NCR, Bengaluru, Hyderabad, Chennai, Kolkata):</strong> 2 - 3 business days.</li>
          <li><strong>Tier 2 & Tier 3 Cities:</strong> 3 - 5 business days.</li>
          <li><strong>North East & Special Pin Codes:</strong> 5 - 7 business days.</li>
        </ul>

        <h2 class="text-lg font-bold text-foreground">4. Cash on Delivery (COD) Terms</h2>
        <p>
          Cash on Delivery is available for order amounts up to ₹5,000. For security and anti-fraud purposes, COD orders may receive an automated verification call or WhatsApp message before dispatch.
        </p>

        <h2 class="text-lg font-bold text-foreground">5. Order Tracking</h2>
        <p>
          Once your package is dispatched, you will receive an automated tracking link via SMS and Email. You can also monitor real-time shipment milestones directly within your <router-link to="/account/orders" class="underline font-bold text-primary">My Orders</router-link> portal.
        </p>
      </div>
    </div>
  </div>
</template>
