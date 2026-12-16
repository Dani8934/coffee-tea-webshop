<script setup>
import OrderStatusBadge from '@components/orders/OrderStatusBadge.vue'
import { formatPrice } from '@utils/formatPrice.mjs'

defineProps({
  order: {
    type: Object,
    required: true
  }
})

function formatDate(value) {
  return new Date(value).toLocaleDateString('hu-HU', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}
</script>

<template>
  <article class="overflow-hidden rounded-[14px] border border-border bg-card">
    <header class="flex flex-wrap items-center justify-between gap-3 px-6 py-4">
      <div>
        <h2 class="font-display text-lg font-semibold tracking-tight">Rendelés #{{ order.id }}</h2>
        <p class="text-sm text-muted-foreground">{{ formatDate(order.created_at) }}</p>
      </div>
      <OrderStatusBadge :status="order.status" />
    </header>

    <hr class="border-border" />

    <ul class="divide-y divide-border px-6">
      <li
        v-for="item of order.items"
        :key="item.id"
        class="flex items-center gap-4 py-4"
      >
        <div class="size-14 shrink-0 overflow-hidden rounded-lg bg-secondary">
          <img
            v-if="item.product?.image"
            :src="`/images/products/${item.product.image}`"
            :alt="item.product.name"
            loading="lazy"
            class="size-full object-cover"
          />
        </div>
        <div class="min-w-0 flex-1">
          <p class="font-display text-base font-medium">{{ item.product?.name ?? 'Termék' }}</p>
          <p class="text-sm text-muted-foreground">
            {{ item.package?.size }} · {{ item.quantity }} db
          </p>
        </div>
        <p class="text-sm font-semibold whitespace-nowrap">
          {{ formatPrice(item.unit_price * item.quantity) }} Ft
        </p>
      </li>
    </ul>

    <hr class="border-border" />

    <footer class="flex flex-col gap-4 px-6 py-4 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <p class="text-xs font-semibold text-muted-foreground">Szállítási cím</p>
        <p class="mt-0.5 text-sm">{{ order.shipping_address }}</p>
      </div>
      <div class="flex flex-col gap-1 sm:min-w-[240px]">
        <div class="flex items-center justify-between text-sm text-muted-foreground">
          <span>Szállítás</span>
          <span>{{ order.shipping_cost > 0 ? `${formatPrice(order.shipping_cost)} Ft` : 'Ingyenes' }}</span>
        </div>
        <div class="flex items-center justify-between font-semibold">
          <span class="text-sm">Végösszeg</span>
          <span class="font-display text-2xl tracking-tight">{{ formatPrice(order.total_price) }} Ft</span>
        </div>
      </div>
    </footer>
  </article>
</template>
