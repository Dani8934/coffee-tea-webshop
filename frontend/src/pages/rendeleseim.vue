<script setup>
import { onMounted, ref, watch } from 'vue'
import { useRouter } from 'vue-router'
import BaseLayout from '@layouts/BaseLayout.vue'
import OrderCard from '@components/orders/OrderCard.vue'
import { useAuthStore } from '@stores/AuthStore.js'
import { api } from '@utils/http.mjs'

const router = useRouter()
const auth = useAuthStore()

const orders = ref([])
const loading = ref(true)
const error = ref('')

watch(
  () => auth.isLoggedIn,
  (loggedIn) => {
    if (!loggedIn) {
      orders.value = []
      router.replace('/bejelentkezes')
    }
  }
)

onMounted(async () => {
  if (!auth.isLoggedIn) {
    router.replace('/bejelentkezes')
    return
  }

  try {
    const response = await api.get('/api/orders')
    const data = response.data.data ?? []
    orders.value =
      auth.isAdmin && auth.user?.id
        ? data.filter((order) => order.user?.id === auth.user.id)
        : data
  } catch (err) {
    if (err.response?.status === 401) {
      router.replace('/bejelentkezes')
      return
    }
    error.value = 'Nem sikerült betölteni a rendeléseidet.'
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <BaseLayout>
    <section class="px-5 pt-8 pb-16 lg:px-20 lg:pt-12 lg:pb-20">
      <div class="mb-8 flex flex-col gap-2">
        <h1 class="font-display text-[40px] leading-tight font-semibold tracking-tight lg:text-[52px]">
          Rendeléseim
        </h1>
        <p class="text-base text-muted-foreground">
          Itt látod a korábbi rendeléseidet, a tételeket és az állapotukat.
        </p>
      </div>

      <p v-if="loading" class="text-muted-foreground">Betöltés…</p>
      <p v-else-if="error" class="text-destructive" role="alert">{{ error }}</p>

      <div
        v-else-if="orders.length === 0"
        class="flex flex-col items-center gap-4 rounded-[14px] border border-border bg-card px-6 py-12 text-center"
      >
        <p class="font-display text-2xl font-semibold">Még nincs rendelésed</p>
        <p class="text-muted-foreground">Nézd meg a kínálatunkat és add le az első rendelésed!</p>
        <RouterLink
          to="/termekek"
          class="inline-flex items-center justify-center rounded-lg bg-primary px-6 py-3 text-sm font-semibold text-primary-foreground"
        >
          Termékek böngészése
        </RouterLink>
      </div>

      <div v-else class="flex flex-col gap-5">
        <OrderCard v-for="order of orders" :key="order.id" :order="order" />
      </div>
    </section>
  </BaseLayout>
</template>

<route lang="yaml">
name: rendeleseim
meta:
  title: Rendeléseim
</route>
