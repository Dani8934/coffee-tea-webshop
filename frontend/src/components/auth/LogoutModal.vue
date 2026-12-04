<script setup>
import { ref, watch } from 'vue'
import { useAuthStore } from '@stores/AuthStore.js'

const open = defineModel(
    { 
        default: false 
    }
)

const auth = useAuthStore()
const dialog = ref(null)
const submitting = ref(false)

watch(open, (value) => {
  if (!dialog.value) return
  if (value) {
    if (!dialog.value.open) dialog.value.showModal()
  } else {
    if (dialog.value.open) dialog.value.close()
  }
})

async function confirm() {
  if (submitting.value) return
  submitting.value = true
  try {
    await auth.logout()
    open.value = false
  } finally {
    submitting.value = false
  }
}
</script>

<template>
  <dialog
    ref="dialog"
    aria-labelledby="logout-title"
    class="m-auto w-[calc(100%-2rem)] max-w-[400px] rounded-[14px] bg-card p-0 text-foreground shadow-[0_16px_48px_rgba(0,0,0,0.2)] backdrop:bg-primary/55"
    @close="open = false"
    @click.self="open = false"
  >
    <div class="flex flex-col gap-5 px-6 py-7 sm:px-8 sm:py-8">
      <h2 id="logout-title" class="font-display text-[28px] font-semibold tracking-tight">
        Kijelentkezés
      </h2>
      <p class="leading-6 text-muted-foreground">Biztosan ki szeretnél lépni?</p>
      <div class="flex flex-col gap-3 sm:flex-row-reverse">
        <button
          type="button"
          class="inline-flex flex-1 cursor-pointer items-center justify-center rounded-lg bg-primary px-7 py-4 font-semibold text-primary-foreground disabled:cursor-not-allowed disabled:opacity-50"
          :disabled="submitting"
          @click="confirm"
        >
          Kijelentkezés
        </button>
        <button
          type="button"
          class="inline-flex flex-1 cursor-pointer items-center justify-center rounded-lg border border-primary px-7 py-[15px] font-semibold"
          :disabled="submitting"
          @click="open = false"
        >
          Mégse
        </button>
      </div>
    </div>
  </dialog>
</template>