<script setup>
import { computed, onMounted, ref } from 'vue'
import { api } from '@utils/http.mjs'
import AdminLayout from '@layouts/AdminLayout.vue'
import OrdersTable from '@components/admin/OrdersTable.vue'
import OrderDetailsModal from '@components/admin/OrderDetailsModal.vue'

const orders = ref([])
const loading = ref(true)
const error = ref('')
const selectedStatus = ref('')
const updatingId = ref(null)
const detailsOpen = ref(false)
const selectedOrder = ref(null)

const statusFilters = [
  { value: '', label: 'Mind' },
  { value: 'feldolgozás alatt', label: 'Feldolgozás alatt' },
  { value: 'szállítás alatt', label: 'Szállítás alatt' },
  { value: 'kézbesítve', label: 'Kézbesítve' },
  { value: 'lemondva', label: 'Lemondva' }
]

async function fetchOrders() {
  loading.value = true
  error.value = ''
  try {
    const response = await api.get('/api/orders')
    orders.value = response.data.data
  } catch {
    error.value = 'Nem sikerült betölteni a rendeléseket.'
  } finally {
    loading.value = false
  }
}

const filteredOrders = computed(() => {
  if (!selectedStatus.value) return orders.value
  return orders.value.filter((o) => o.status === selectedStatus.value)
})

function openDetails(order) {
  selectedOrder.value = order
  detailsOpen.value = true
}

async function handleStatusChange(order, newStatus) {
  updatingId.value = order.id
  error.value = ''
  try {
    const response = await api.put(`/api/orders/${order.id}/status`, { status: newStatus })
    order.status = response.data.data.status
  } catch {
    error.value = 'Nem sikerült módosítani a rendelés státuszát.'
  } finally {
    updatingId.value = null
  }
}

onMounted(fetchOrders)
</script>

<template>
  <AdminLayout>
    <div class="flex flex-col gap-6">
      <div>
        <h1 class="font-display text-3xl font-semibold tracking-tight lg:text-4xl">Rendelések</h1>
        <p class="mt-1 text-sm text-muted-foreground">
          Állítsd át a rendelés állapotát a státusz melletti legördülő menüvel.
        </p>
      </div>

      <div class="flex flex-wrap gap-2">
        <button
          v-for="filter of statusFilters"
          :key="filter.value"
          type="button"
          class="cursor-pointer rounded-full border px-4 py-1.5 text-xs font-semibold transition-colors"
          :class="
            selectedStatus === filter.value
              ? 'border-primary bg-primary text-primary-foreground'
              : 'border-border bg-card text-foreground hover:bg-secondary'
          "
          @click="selectedStatus = filter.value"
        >
          {{ filter.label }}
        </button>
      </div>

      <p v-if="error" class="text-sm text-destructive" role="alert">{{ error }}</p>
      <p v-if="loading" class="text-sm text-muted-foreground">Betöltés…</p>

      <template v-else>
        <OrdersTable
          :orders="filteredOrders"
          :updating-id="updatingId"
          @select="openDetails"
          @update-status="handleStatusChange"
        />
        <p class="text-xs text-muted-foreground">{{ filteredOrders.length }} rendelés</p>
      </template>
    </div>

    <OrderDetailsModal v-model="detailsOpen" :order="selectedOrder" />
  </AdminLayout>
</template>

<route lang="yaml">
name: admin-orders
meta:
  title: Admin – Rendelések
  requiresAdmin: true
</route>
