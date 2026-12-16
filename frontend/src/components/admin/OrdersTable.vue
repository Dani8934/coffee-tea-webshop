<script setup>
import OrderStatusSelect from '@components/admin/OrderStatusSelect.vue'
import { formatPrice } from '@utils/formatPrice.mjs'

defineProps({
  orders: {
    type: Array,
    required: true
  },
  updatingId: {
    type: Number,
    default: null
  }
})

const emit = defineEmits(['select', 'update-status'])

function formatDate(value) {
  return new Date(value).toLocaleDateString('hu-HU', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}

function itemsCount(order) {
  return (order.items ?? []).reduce((sum, item) => sum + item.quantity, 0)
}
</script>

<template>
  <div class="overflow-x-auto rounded-[14px] border border-border bg-card">
    <table class="w-full text-left text-sm">
      <thead class="border-b border-border bg-secondary/60 text-xs font-medium text-muted-foreground">
        <tr>
          <th class="px-5 py-3.5">Rendelés</th>
          <th class="px-4 py-3.5">Dátum</th>
          <th class="px-4 py-3.5">Vásárló</th>
          <th class="px-4 py-3.5">Tételek</th>
          <th class="px-4 py-3.5">Végösszeg</th>
          <th class="px-5 py-3.5">Állapot</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-border">
        <tr v-if="orders.length === 0">
          <td colspan="6" class="px-5 py-8 text-center text-muted-foreground">
            Nincs megjeleníthető rendelés.
          </td>
        </tr>
        <tr v-for="order of orders" :key="order.id" class="hover:bg-background/60">
          <td class="px-5 py-4 font-semibold whitespace-nowrap">
            <button
              type="button"
              class="cursor-pointer underline underline-offset-4 hover:text-tea"
              @click="emit('select', order)"
            >
              #{{ order.id }}
            </button>
          </td>
          <td class="px-4 py-4 text-muted-foreground whitespace-nowrap">
            {{ formatDate(order.created_at) }}
          </td>
          <td class="px-4 py-4 whitespace-nowrap">{{ order.user?.name ?? '–' }}</td>
          <td class="px-4 py-4 whitespace-nowrap">{{ itemsCount(order) }} tétel</td>
          <td class="px-4 py-4 font-semibold whitespace-nowrap">
            {{ formatPrice(order.total_price) }} Ft
          </td>
          <td class="px-5 py-4 whitespace-nowrap">
            <OrderStatusSelect
              :model-value="order.status"
              :disabled="updatingId === order.id"
              @change="emit('update-status', order, $event)"
            />
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
