<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { Check, ShoppingCart } from '@lucide/vue'
import BaseLayout from '@layouts/BaseLayout.vue'
import CartItem from '@components/cart/CartItem.vue'
import CartSummary from '@components/cart/CartSummary.vue'
import { useAuthStore } from '@stores/AuthStore.js'
import { useCartStore } from '@stores/CartStore.js'
import { api } from '@utils/http.mjs'
import { formatPrice } from '@utils/formatPrice.mjs'

const router = useRouter()
const auth = useAuthStore()
const cart = useCartStore()

const shipping = reactive({
  name: auth.user?.name ?? '',
  phone: '',
  zip: '',
  city: '',
  street: ''
})

const errors = reactive({
  name: '',
  phone: '',
  zip: '',
  city: '',
  street: ''
})

const submitting = ref(false)
const orderError = ref('')
const submittedOrder = ref(null)

function clearError(field) {
  errors[field] = ''
}

function validate() {
  errors.name = shipping.name.trim().length < 2 ? 'Add meg a teljes neved.' : ''
  errors.phone =
    !/^\+?[0-9\s-]{8,20}$/.test(shipping.phone.trim())
      ? 'Adj meg érvényes telefonszámot.'
      : ''
  errors.zip = !/^\d{4}$/.test(shipping.zip.trim()) ? 'Adj meg 4 számjegyű irányítószámot.' : ''
  errors.city = shipping.city.trim().length < 2 ? 'Add meg a várost.' : ''
  errors.street = shipping.street.trim().length < 3 ? 'Add meg az utcát és a házszámot.' : ''

  return !Object.values(errors).some(Boolean)
}

async function submitOrder() {
  if (submitting.value) return
  orderError.value = ''

  if (!auth.isLoggedIn) {
    router.push('/bejelentkezes')
    return
  }

  if (cart.items.length === 0 || !validate()) return

  submitting.value = true
  try {
    const address = `${shipping.name.trim()}, ${shipping.zip.trim()} ${shipping.city.trim()}, ${shipping.street.trim()}`
    const payload = {
      shipping_address: address,
      items: cart.items.map((item) => ({
        package_id: item.package.id,
        quantity: item.quantity
      }))
    }

    const response = await api.post('/api/orders', payload)
    const order = response.data.data

    submittedOrder.value = {
      id: order.id,
      address: order.shipping_address,
      count: cart.count,
      total: order.total_price
    }

    cart.clear()
    shipping.name = auth.user?.name ?? ''
    shipping.phone = ''
    shipping.zip = ''
    shipping.city = ''
    shipping.street = ''
  } catch (err) {
    if (err.response?.status === 401) {
      orderError.value = 'A munkameneted lejárt, kérjük jelentkezz be újra.'
    } else {
      orderError.value = err.response?.data?.message ?? 'Nem sikerült leadni a rendelést.'
    }
  } finally {
    submitting.value = false
  }
}

const buttonPrimary =
  'inline-flex items-center justify-center rounded-lg bg-primary px-7 py-4 font-semibold text-primary-foreground'
const buttonSecondary =
  'inline-flex items-center justify-center rounded-lg border border-primary px-7 py-[15px] font-semibold'
</script>

<template>
  <BaseLayout>
    <section
      v-if="submittedOrder"
      class="flex flex-col items-center justify-center gap-5 px-5 py-16 text-center lg:min-h-[480px] lg:px-20 lg:py-10"
    >
      <div class="flex size-30 items-center justify-center rounded-full bg-secondary">
        <Check class="size-12 text-tea" aria-hidden="true" />
      </div>
      <h1 class="font-display text-[34px] font-semibold tracking-tight lg:text-[44px]">
        Köszönjük a rendelésed!
      </h1>
      <p class="max-w-[460px] text-[17px] leading-[26px] text-muted-foreground">
        A #{{ submittedOrder.id }} számú rendelésedet rögzítettük ({{ submittedOrder.count }} tétel,
        {{ formatPrice(submittedOrder.total) }} Ft). Szállítási cím: {{ submittedOrder.address }}.
      </p>
      <div class="flex w-full max-w-sm flex-col gap-3 sm:w-auto sm:max-w-none sm:flex-row sm:flex-wrap sm:justify-center">
        <RouterLink to="/rendeleseim" :class="buttonPrimary">
          Rendeléseim megtekintése
        </RouterLink>
        <RouterLink to="/termekek" :class="buttonSecondary">
          Termékek böngészése
        </RouterLink>
      </div>
    </section>

    <section
      v-else-if="cart.items.length === 0"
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
      <div class="flex w-full max-w-sm flex-col gap-3 sm:w-auto sm:max-w-none sm:flex-row sm:flex-wrap sm:justify-center">
        <RouterLink to="/termekek" :class="buttonPrimary">
          Termékek böngészése
        </RouterLink>
        <RouterLink to="/termekek?category=tea" :class="buttonSecondary">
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
          <div
            v-if="!auth.isLoggedIn"
            class="flex flex-wrap items-center justify-between gap-3 rounded-[14px] border border-border bg-secondary px-5 py-4 text-sm"
          >
            <p class="font-medium">A rendelés leadásához be kell jelentkezned.</p>
            <RouterLink to="/bejelentkezes" class="font-semibold underline underline-offset-4">
              Bejelentkezés
            </RouterLink>
          </div>

          <p
            v-if="orderError"
            class="rounded-[14px] border border-destructive/30 bg-destructive/10 px-5 py-4 text-sm font-medium text-destructive"
            role="alert"
          >
            {{ orderError }}
          </p>

          <div class="flex flex-col gap-5 rounded-[14px] bg-card p-5 lg:p-8">
            <h2 class="font-display text-2xl font-medium tracking-tight lg:text-[28px] lg:font-semibold">
              Kosártételek
            </h2>
            <template v-for="(item, index) of cart.items" :key="item.id">
              <hr v-if="index > 0" class="border-border" />
              <CartItem :item="item" @update-quantity="cart.setQuantity" @remove="cart.removeItem" />
            </template>
          </div>

          <form novalidate class="flex flex-col gap-5 rounded-[14px] bg-card p-5 lg:p-8" @submit.prevent="submitOrder">
            <h2 class="font-display text-2xl font-medium tracking-tight lg:text-[28px] lg:font-semibold">
              Szállítási adatok
            </h2>
            <div class="flex flex-col gap-4">
              <div class="flex flex-col gap-4 lg:flex-row">
                <div class="field lg:flex-1">
                  <label for="ship-name">Teljes név</label>
                  <input
                    id="ship-name"
                    v-model="shipping.name"
                    type="text"
                    autocomplete="name"
                    placeholder="Teljes neved"
                    :class="{ 'field-input--error': errors.name }"
                    :aria-invalid="Boolean(errors.name)"
                    @input="clearError('name')"
                  />
                  <p v-if="errors.name" class="field-error">{{ errors.name }}</p>
                </div>
                <div class="field lg:flex-1">
                  <label for="ship-phone">Telefonszám</label>
                  <input
                    id="ship-phone"
                    v-model="shipping.phone"
                    type="tel"
                    autocomplete="tel"
                    placeholder="+36 30 123 4567"
                    :class="{ 'field-input--error': errors.phone }"
                    :aria-invalid="Boolean(errors.phone)"
                    @input="clearError('phone')"
                  />
                  <p v-if="errors.phone" class="field-error">{{ errors.phone }}</p>
                </div>
              </div>
              <div class="flex gap-3 lg:gap-4">
                <div class="field w-30 shrink-0 lg:w-45">
                  <label for="ship-zip">Irányítószám</label>
                  <input
                    id="ship-zip"
                    v-model="shipping.zip"
                    type="text"
                    inputmode="numeric"
                    maxlength="4"
                    autocomplete="postal-code"
                    placeholder="1051"
                    :class="{ 'field-input--error': errors.zip }"
                    :aria-invalid="Boolean(errors.zip)"
                    @input="clearError('zip')"
                  />
                  <p v-if="errors.zip" class="field-error">{{ errors.zip }}</p>
                </div>
                <div class="field min-w-0 flex-1">
                  <label for="ship-city">Város</label>
                  <input
                    id="ship-city"
                    v-model="shipping.city"
                    type="text"
                    autocomplete="address-level2"
                    placeholder="Budapest"
                    :class="{ 'field-input--error': errors.city }"
                    :aria-invalid="Boolean(errors.city)"
                    @input="clearError('city')"
                  />
                  <p v-if="errors.city" class="field-error">{{ errors.city }}</p>
                </div>
              </div>
              <div class="field">
                <label for="ship-street">Utca, házszám</label>
                <input
                  id="ship-street"
                  v-model="shipping.street"
                  type="text"
                  autocomplete="street-address"
                  placeholder="Példa utca 12."
                  :class="{ 'field-input--error': errors.street }"
                  :aria-invalid="Boolean(errors.street)"
                  @input="clearError('street')"
                />
                <p v-if="errors.street" class="field-error">{{ errors.street }}</p>
              </div>
            </div>
          </form>
        </div>

        <CartSummary
          class="order-2 lg:w-105 lg:shrink-0"
          :subtotal="cart.subtotal"
          :count="cart.count"
          :submitting="submitting"
          @checkout="submitOrder"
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

.field input.field-input--error {
  @apply border-destructive focus-visible:border-destructive focus-visible:ring-destructive/30;
}

.field-error {
  @apply text-xs font-medium text-destructive;
}
</style>

<route lang="yaml">
name: kosar
meta:
  title: Kosár
</route>
