<script setup>
import { reactive, ref, watch } from 'vue'
import { X } from '@lucide/vue'

const open = defineModel({ default: false })

defineProps({
  submitting: {
    type: Boolean,
    default: false
  },
  serverError: {
    type: String,
    default: ''
  }
})

const emit = defineEmits(['submit'])

const dialog = ref(null)
const passwordError = ref('')

const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: ''
})

function resetForm() {
  Object.assign(form, { name: '', email: '', password: '', password_confirmation: '' })
  passwordError.value = ''
}

watch(open, (value) => {
  if (!dialog.value) return
  if (value) {
    if (!dialog.value.open) dialog.value.showModal()
  } else {
    if (dialog.value.open) dialog.value.close()
    resetForm()
  }
})

function submit() {
  if (form.password !== form.password_confirmation) {
    passwordError.value = 'A két jelszó nem egyezik.'
    return
  }
  passwordError.value = ''
  emit('submit', { ...form })
}
</script>

<template>
  <dialog
    ref="dialog"
    aria-labelledby="register-title"
    class="m-auto w-[calc(100%-2rem)] max-w-[460px] rounded-[14px] bg-card p-0 text-foreground shadow-[0_16px_48px_rgba(0,0,0,0.2)] backdrop:bg-primary/55"
    @close="open = false"
    @click.self="open = false"
  >
    <div class="flex flex-col gap-5 px-6 py-7 sm:px-10 sm:py-9">
      <div class="flex items-center justify-between gap-4">
        <h2 id="register-title" class="font-display text-[32px] font-semibold tracking-[-0.02em] sm:text-4xl">
          Regisztráció
        </h2>
        <button
          type="button"
          class="inline-flex shrink-0 cursor-pointer items-center justify-center rounded-full bg-background p-2.5 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
          @click="open = false"
        >
          <X class="size-5" aria-hidden="true" />
          <span class="sr-only">Bezárás</span>
        </button>
      </div>

      <p class="leading-6 text-muted-foreground">
        Hozz létre fiókot, hogy leadhasd és követhesd a rendeléseidet.
      </p>

      <form class="flex flex-col gap-5" @submit.prevent="submit">
        <div class="field">
          <label for="register-name">Név</label>
          <input
            id="register-name"
            v-model="form.name"
            type="text"
            autocomplete="name"
            placeholder="Teljes neved"
            maxlength="100"
            required
          />
        </div>

        <div class="field">
          <label for="register-email">E-mail cím</label>
          <input
            id="register-email"
            v-model="form.email"
            type="email"
            autocomplete="email"
            placeholder="pelda@email.hu"
            maxlength="150"
            required
          />
        </div>

        <div class="field">
          <label for="register-password">Jelszó</label>
          <input
            id="register-password"
            v-model="form.password"
            type="password"
            autocomplete="new-password"
            placeholder="Jelszavad"
            minlength="8"
            required
          />
        </div>

        <div class="field">
          <label for="register-password-confirmation">Jelszó újra</label>
          <input
            id="register-password-confirmation"
            v-model="form.password_confirmation"
            type="password"
            autocomplete="new-password"
            placeholder="Jelszavad még egyszer"
            minlength="8"
            required
          />
          <p v-if="passwordError" class="text-xs text-destructive">{{ passwordError }}</p>
        </div>

        <p v-if="serverError" class="text-sm text-destructive" role="alert">
          {{ serverError }}
        </p>

        <button
          type="submit"
          class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-primary px-7 py-4 font-semibold text-primary-foreground disabled:cursor-not-allowed disabled:opacity-50"
          :disabled="submitting"
        >
          Fiók létrehozása
        </button>
      </form>

      <p class="flex justify-center gap-1.5 text-[15px] text-muted-foreground">
        Már van fiókod?
        <button type="button" class="switch-link" @click="open = false">
          Bejelentkezés
        </button>
      </p>
    </div>
  </dialog>
</template>

<style scoped>
@reference "../../assets/main.css";

.field {
  @apply flex flex-col gap-2;
}

.field label {
  @apply text-sm font-semibold;
}

.field input {
  @apply w-full rounded-lg border border-border bg-card px-4 py-[15px] outline-none placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30;
}

.switch-link {
  @apply cursor-pointer font-semibold text-foreground underline underline-offset-2;
}
</style>