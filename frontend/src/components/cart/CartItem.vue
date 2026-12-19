<script setup>
import { computed } from 'vue'
import { Minus, Plus } from '@lucide/vue'
import { formatPrice } from '@utils/formatPrice.mjs'
import { getProductImageUrl } from '@utils/imageUrl.mjs';

const { item } = defineProps({
  item: {
    type: Object,
    required: true
  }
})

const emit = defineEmits(['update-quantity', 'remove'])

const lineTotal = computed(() => item.quantity * item.package.price)
</script>

<template>
  <article class="flex flex-col gap-3.5 lg:flex-row lg:items-center lg:gap-5">
    <div class="flex flex-1 items-center gap-3.5 lg:gap-5">
      <div class="size-18 shrink-0 overflow-hidden rounded-lg bg-secondary lg:size-24">
        <img
          v-if="item.product.image"
          :src="getProductImageUrl(item.product.image)"
          :alt="item.product.name"
          loading="lazy"
          class="size-full object-cover"
        />
      </div>

      <div class="flex min-w-0 flex-1 flex-col gap-1">
        <h3 class="font-display text-[22px] font-medium tracking-tight lg:text-2xl">
          {{ item.product.name }}
        </h3>
        <p class="text-sm text-muted-foreground">
          {{ item.product.category?.name }} · {{ item.package.size }}
        </p>
        <p class="font-semibold lg:hidden">{{ formatPrice(lineTotal) }} Ft</p>
        <button
          type="button"
          class="hidden cursor-pointer self-start text-sm font-medium hover:underline lg:block"
          @click="emit('remove', item.id)"
        >
          Törlés
        </button>
      </div>
    </div>

    <div class="flex items-center justify-between lg:contents">
      <div class="inline-flex items-center gap-0.5 rounded-lg border border-border bg-card p-1.5">
        <button
          type="button"
          class="stepper-button"
          :disabled="item.quantity <= 1"
          @click="emit('update-quantity', item.id, item.quantity - 1)"
        >
          <Minus class="size-4.5" aria-hidden="true" />
          <span class="sr-only">Mennyiség csökkentése</span>
        </button>
        <span class="px-3.5 font-semibold" aria-live="polite">{{ item.quantity }}</span>
        <button
          type="button"
          class="stepper-button"
          :disabled="item.quantity >= Math.min(item.package.stock, 99)"
          @click="emit('update-quantity', item.id, item.quantity + 1)"
        >
          <Plus class="size-4.5" aria-hidden="true" />
          <span class="sr-only">Mennyiség növelése</span>
        </button>
      </div>

      <button
        type="button"
        class="cursor-pointer text-sm font-medium hover:underline lg:hidden"
        @click="emit('remove', item.id)"
      >
        Törlés
      </button>

      <p class="hidden w-28 shrink-0 text-right text-lg font-semibold lg:block">
        {{ formatPrice(lineTotal) }} Ft
      </p>
    </div>
  </article>
</template>

<style scoped>
@reference "../../assets/main.css";

.stepper-button {
  @apply inline-flex size-9 cursor-pointer items-center justify-center rounded-full bg-background disabled:cursor-not-allowed disabled:opacity-40;
}
</style>