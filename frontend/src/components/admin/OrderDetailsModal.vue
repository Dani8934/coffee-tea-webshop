<script setup>
import { ref, watch } from 'vue'
import { X } from '@lucide/vue'
import { formatPrice } from '@utils/formatPrice.mjs'

const open = defineModel({ default: false })

defineProps({
  order: {
    type: Object,
    default: null
  }
})

const dialog = ref(null)

watch(open, (value) => {
  if (!dialog.value) return
  if (value) {
    if (!dialog.value.open) dialog.value.showModal()
  } else if (dialog.value.open) {
    dialog.value.close()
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
  <dialog
    ref="dialog"
    aria-labelledby="order-details-title"
    class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-[600px] overflow-y-auto rounded-[14px] bg-card p-0 text-foreground shadow-[0_16px_48px_rgba(0,0,0,0.2)] backdrop:bg-primary/55"
    @close="open = false"
    @click.self="open = false"
  >
    <div v-if="order" class="flex flex-col gap-5 px-6 py-7 sm:px-8 sm:py-8">
      <div class="flex items-start justify-between gap-4">
        <div>
          <h2 id="order-details-title" class="font-display text-2xl font-semibold tracking-tight">
            Rendelés #{{ order.id }}
          </h2>
          <p class="text-sm text-muted-foreground">{{ formatDate(order.created_at) }}</p>
        </div>
        <button
          type="button"
          class="inline-flex shrink-0 cursor-pointer items-center justify-center rounded-full bg-background p-2"
          @click="open = false"
        >
          <X class="size-5" aria-hidden="true" />
          <span class="sr-only">Bezárás</span>
        </button>
      </div>

      <div class="grid gap-3 rounded-lg bg-background p-4 text-sm sm:grid-cols-2">
        <div>
          <p class="text-xs font-semibold text-muted-foreground">Vásárló</p>
          <p class="font-medium">{{ order.user?.name ?? '–' }}</p>
          <p class="text-muted-foreground">{{ order.user?.email }}</p>
        </div>
        <div>
          <p class="text-xs font-semibold text-muted-foreground">Szállítási cím</p>
          <p>{{ order.shipping_address }}</p>
        </div>
      </div>

      <ul class="divide-y divide-border">
        <li
          v-for="item of order.items"
          :key="item.id"
          class="flex items-center justify-between gap-4 py-3 text-sm"
        >
          <div>
            <p class="font-semibold">{{ item.product?.name ?? 'Termék' }}</p>
            <p class="text-xs text-muted-foreground">
              {{ item.package?.size }} · {{ item.quantity }} db × {{ formatPrice(item.unit_price) }} Ft
            </p>
          </div>
          <p class="font-semibold whitespace-nowrap">
            {{ formatPrice(item.unit_price * item.quantity) }} Ft
          </p>
        </li>
      </ul>

      <hr class="border-border" />

      <div class="flex flex-col gap-1.5 text-sm">
        <div class="flex justify-between text-muted-foreground">
          <span>Szállítási díj</span>
          <span>{{ order.shipping_cost > 0 ? `${formatPrice(order.shipping_cost)} Ft` : 'Ingyenes' }}</span>
        </div>
        <div class="flex justify-between text-base font-semibold">
          <span>Végösszeg</span>
          <span class="font-display text-xl">{{ formatPrice(order.total_price) }} Ft</span>
        </div>
      </div>
    </div>
  </dialog>
</template>
