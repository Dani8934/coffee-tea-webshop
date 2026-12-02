<script setup>
import { reactive } from 'vue'
import { ShoppingCart } from '@lucide/vue'
import BaseLayout from '@layouts/BaseLayout.vue'
import CartItem from '@components/cart/CartItem.vue'
import CartSummary from '@components/cart/CartSummary.vue'
import { useCartStore } from '@stores/CartStore.js'

const cart = useCartStore()

const shipping = reactive({
  name: '',
  phone: '',
  zip: '',
  city: '',
  street: ''
})

const buttonPrimary =
  'inline-flex items-center justify-center rounded-lg bg-primary px-7 py-4 font-semibold text-primary-foreground'
const buttonSecondary =
  'inline-flex items-center justify-center rounded-lg border border-primary px-7 py-[15px] font-semibold'
</script>

<template>
  <BaseLayout>
    <section
      v-if="cart.items.length === 0"
      class="flex flex-col items-center justify-center gap-5 px-5 py-16 text-center lg:min-h-[480px] lg:px-20 lg:py-10"
    >
      <div class="flex size-30 items-center justify-center rounded-full bg-secondary">
        <ShoppingCart class="size-12 text-tea" aria-hidden="true" />
      </div>
      <h1 class="font-display text-[34px] font-semibold tracking-tight lg:text-[44px]">
        A kosarad üres
      </h1>
      <p class="max-w-[460px] text-[17px] leading-[26px] text-muted-foreground">
        Még nem tettél semmit a kosárba. Nézd meg a kávé- és teakínálatunkat!
      </p>
      <div class="flex flex-wrap justify-center gap-3">
        <RouterLink to="/termekek" :class="buttonPrimary">
          Termékek böngészése
        </RouterLink>
        <RouterLink to="/tea" :class="buttonSecondary">
          Teák megtekintése
        </RouterLink>
      </div>
    </section>

    <section v-else>
      <h1
        class="px-5 pt-6 pb-4 font-display text-[40px] font-semibold tracking-tight lg:px-20 lg:pt-10 lg:pb-6 lg:text-[56px]"
      >
        Kosár és pénztár
      </h1>

      <div class="flex flex-col gap-4 px-5 pb-10 lg:flex-row lg:items-start lg:gap-10 lg:px-20 lg:pb-20">
        <div class="order-1 flex flex-col gap-4 lg:flex-1 lg:gap-6">
          <div class="flex flex-col gap-5 rounded-[14px] bg-card p-5 lg:p-8">
            <h2 class="font-display text-2xl font-medium tracking-tight lg:text-[28px] lg:font-semibold">
              Kosártételek
            </h2>
            <template v-for="(item, index) of cart.items" :key="item.id">
              <hr v-if="index > 0" class="border-border" />
              <CartItem :item="item" @update-quantity="cart.setQuantity" @remove="cart.removeItem" />
            </template>
          </div>

          <form class="flex flex-col gap-5 rounded-[14px] bg-card p-5 lg:p-8" @submit.prevent>
            <h2 class="font-display text-2xl font-medium tracking-tight lg:text-[28px] lg:font-semibold">
              Szállítási adatok
            </h2>
            <div class="flex flex-col gap-4">
              <div class="flex flex-col gap-4 lg:flex-row">
                <div class="field lg:flex-1">
                  <label for="ship-name">Teljes név</label>
                  <input id="ship-name" v-model="shipping.name" type="text" autocomplete="name" placeholder="Teljes neved" />
                </div>
                <div class="field lg:flex-1">
                  <label for="ship-phone">Telefonszám</label>
                  <input id="ship-phone" v-model="shipping.phone" type="tel" autocomplete="tel" placeholder="+36 30 123 4567" />
                </div>
              </div>
              <div class="flex gap-3 lg:gap-4">
                <div class="field w-30 shrink-0 lg:w-45">
                  <label for="ship-zip">Irányítószám</label>
                  <input id="ship-zip" v-model="shipping.zip" type="text" inputmode="numeric" autocomplete="postal-code" placeholder="1051" />
                </div>
                <div class="field min-w-0 flex-1">
                  <label for="ship-city">Város</label>
                  <input id="ship-city" v-model="shipping.city" type="text" autocomplete="address-level2" placeholder="Budapest" />
                </div>
              </div>
              <div class="field">
                <label for="ship-street">Utca, házszám</label>
                <input id="ship-street" v-model="shipping.street" type="text" autocomplete="street-address" placeholder="Példa utca 12." />
              </div>
            </div>
          </form>
        </div>

        <CartSummary
          class="order-2 lg:w-105 lg:shrink-0"
          :subtotal="cart.subtotal"
          :count="cart.count"
        />
      </div>
    </section>
  </BaseLayout>
</template>

<style scoped>
@reference "../assets/main.css";

.field {
  @apply flex flex-col gap-2;
}

.field label {
  @apply text-sm font-semibold;
}

.field input {
  @apply w-full rounded-lg border border-border bg-card px-4 py-[15px] text-[15px] outline-none placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30;
}
</style>

<route lang="yaml">
name: kosar
meta:
  title: Kosár
</route>