<script setup>
import { computed } from 'vue'
import { formatPrice } from '@utils/formatPrice.mjs'

const { subtotal } = defineProps({
  subtotal: {
    type: Number,
    required: true
  },
  count: {
    type: Number,
    required: true
  },
  submitting: {
    type: Boolean,
    default: false
  }
})

defineEmits(['checkout'])

const FREE_SHIPPING_FROM = 15000
const SHIPPING_FEE = 1490

const shippingCost = computed(() => (subtotal >= FREE_SHIPPING_FROM ? 0 : SHIPPING_FEE))
const total = computed(() => subtotal + shippingCost.value)
const missingForFreeShipping = computed(() => FREE_SHIPPING_FROM - subtotal)
</script>

<template>
  <aside class="flex flex-col gap-4 rounded-[14px] bg-card p-5 lg:p-8">
    <h2 class="font-display text-2xl font-medium tracking-tight lg:text-[28px] lg:font-semibold">
      Összegzés
    </h2>

    <div class="flex items-center justify-between">
      <span class="text-muted-foreground">Részösszeg ({{ count }} tétel)</span>
      <span class="font-semibold">{{ formatPrice(subtotal) }} Ft</span>
    </div>
    <div class="flex items-center justify-between">
      <span class="text-muted-foreground">Szállítási díj</span>
      <span class="font-semibold">
        {{ shippingCost > 0 ? `${formatPrice(shippingCost)} Ft` : 'Ingyenes' }}
      </span>
    </div>

    <p v-if="shippingCost > 0" class="rounded-lg bg-secondary px-3.5 py-2.5 text-sm font-medium leading-5">
      Még {{ formatPrice(missingForFreeShipping) }} Ft a díjmentes szállításig
    </p>

    <hr class="border-border" />

    <div class="flex items-center justify-between font-semibold">
      <span>Végösszeg</span>
      <span class="font-display text-[32px] tracking-tight">{{ formatPrice(total) }} Ft</span>
    </div>

    <button
      type="button"
      class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-primary px-7 py-4 text-[15px] font-semibold text-primary-foreground disabled:cursor-not-allowed disabled:opacity-50"
      :disabled="submitting"
      @click="$emit('checkout')"
    >
      {{ submitting ? 'Rendelés küldése…' : 'Rendelés leadása' }}
    </button>
  </aside>
</template>