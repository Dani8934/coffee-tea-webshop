<script setup>
import { ref, watch } from 'vue'

const open = defineModel({ default: false })

defineProps({
    title: {
        type: String,
        default: 'Megerősítés'
    },
    message: {
        type: String,
        required: true
    },
    confirmLabel: {
        type: String,
        default: 'Törlés'
    },
    loading: {
        type: Boolean,
        default: false
    }
})

const emit = defineEmits(['confirm'])
const dialog = ref(null)

watch(open, (value) => {
    if (!dialog.value) return
    if (value) {
        if (!dialog.value.open) dialog.value.showModal()
    } else {
        if (dialog.value.open) dialog.value.close()
    }
})
</script>

<template>
    <dialog
        ref="dialog"
        aria-labelledby="confirm-title"
        class="m-auto w-[calc(100%-2rem)] max-w-[420px] rounded-[14px] bg-card p-0 text-foreground shadow-[0_16px_48px_rgba(0,0,0,0.2)] backdrop:bg-primary/55"
        @close="open = false"
        @click.self="open = false"
    >
        <div class="flex flex-col gap-5 px-6 py-7 sm:px-8 sm:py-8">
        <h2 id="confirm-title" class="font-display text-2xl font-semibold tracking-tight">
            {{ title }}
        </h2>
        <p class="leading-6 text-muted-foreground">{{ message }}</p>
        <div class="flex flex-col gap-3 sm:flex-row-reverse">
            <button
            type="button"
            class="inline-flex flex-1 cursor-pointer items-center justify-center rounded-lg bg-destructive px-6 py-3 font-semibold text-destructive-foreground disabled:cursor-not-allowed disabled:opacity-50"
            :disabled="loading"
            @click="emit('confirm')"
            >
            {{ confirmLabel }}
            </button>
            <button
            type="button"
            class="inline-flex flex-1 cursor-pointer items-center justify-center rounded-lg border border-border px-6 py-3 font-semibold"
            :disabled="loading"
            @click="open = false"
            >
            Mégse
            </button>
        </div>
        </div>
    </dialog>
</template>