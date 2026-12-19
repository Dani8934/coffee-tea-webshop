<script setup>
import { formatPrice } from '@utils/formatPrice.mjs'
import { getProductImageUrl } from '@utils/imageUrl.mjs'

defineProps({
    products: {
        type: Array,
        required: true
    }
})

const emit = defineEmits(['edit', 'delete'])

function minPrice(product) {
    if (!product.packages?.length) return null
    return Math.min(...product.packages.map((p) => p.price))
}

function originText(product) {
    if (!product.origin) return '–'
    return product.region ? `${product.origin}, ${product.region}` : product.origin
}
</script>

<template>
    <div class="overflow-x-auto rounded-[14px] border border-border bg-card">
        <table class="w-full text-left text-sm">
        <thead class="border-b border-border bg-secondary/60 text-xs font-medium text-muted-foreground">
            <tr>
            <th class="px-5 py-3.5">Termék</th>
            <th class="px-4 py-3.5">Kategória</th>
            <th class="px-4 py-3.5">Származás</th>
            <th class="px-4 py-3.5">Ár (-tól)</th>
            <th class="px-4 py-3.5">Készlet</th>
            <th class="px-5 py-3.5 text-right"><span class="sr-only">Műveletek</span></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-border">
            <tr v-for="product of products" :key="product.id" class="hover:bg-background/60">
            <td class="px-5 py-4">
                <div class="flex items-center gap-3.5">
                <div class="size-12 shrink-0 overflow-hidden rounded-lg bg-secondary">
                    <img
                    v-if="product.image"
                    :src="getProductImageUrl(product.image)"
                    :alt="product.name"
                    loading="lazy"
                    class="size-full object-cover"
                    />
                </div>
                <div class="min-w-0">
                    <p class="font-display text-base font-semibold tracking-tight">{{ product.name }}</p>
                    <p class="text-xs text-muted-foreground">
                    {{ product.type }}<span v-if="product.detail">, {{ product.detail }}</span>
                    </p>
                </div>
                </div>
            </td>
            <td class="px-4 py-4 whitespace-nowrap">{{ product.category?.name ?? '–' }}</td>
            <td class="px-4 py-4 whitespace-nowrap">{{ originText(product) }}</td>
            <td class="px-4 py-4 font-semibold whitespace-nowrap">
                {{ minPrice(product) !== null ? `${formatPrice(minPrice(product))} Ft` : '–' }}
            </td>
            <td class="px-4 py-4 whitespace-nowrap">{{ product.stock ?? 0 }}</td>
            <td class="px-5 py-4 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-4">
                <button
                    type="button"
                    class="cursor-pointer font-semibold hover:underline"
                    @click="emit('edit', product)"
                >
                    Szerkesztés
                </button>
                <button
                    type="button"
                    class="cursor-pointer font-semibold text-destructive hover:underline"
                    @click="emit('delete', product)"
                >
                    Törlés
                </button>
                </div>
            </td>
            </tr>
        </tbody>
        </table>
    </div>
</template>