<script setup>
import { reactive } from 'vue'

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

const emit = defineEmits(['submit', 'open-register'])

const form = reactive({
  email: '',
  password: ''
})

function submit() {
  emit('submit', { email: form.email, password: form.password })
}
</script>

<template>
  <div class="flex flex-col gap-6 lg:gap-5">
    <div class="flex flex-col gap-2 lg:gap-5">
      <h1 class="font-display text-[36px] leading-tight font-semibold tracking-[-0.02em] lg:text-[44px]">
        Bejelentkezés
      </h1>
      <p class="text-base leading-6 text-muted-foreground">
        Add meg az e-mail címed és a jelszavad.
      </p>
    </div>

    <form class="flex flex-col gap-4 lg:gap-5" @submit.prevent="submit">
      <div class="field">
        <label for="login-email">E-mail cím</label>
        <input
          id="login-email"
          v-model="form.email"
          type="email"
          autocomplete="email"
          placeholder="pelda@email.hu"
          required
        />
      </div>

      <div class="field">
        <label for="login-password">Jelszó</label>
        <input
          id="login-password"
          v-model="form.password"
          type="password"
          autocomplete="current-password"
          placeholder="Jelszavad"
          required
        />
      </div>

      <p v-if="serverError" class="text-sm text-destructive" role="alert">
        {{ serverError }}
      </p>

      <div class="mt-2 flex flex-col gap-5 lg:mt-0">
        <button
          type="submit"
          class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-primary px-7 py-4 text-[15px] font-semibold text-primary-foreground disabled:cursor-not-allowed disabled:opacity-50 lg:text-base"
          :disabled="submitting"
        >
          Belépés
        </button>

        <RouterLink
          to="/"
          class="inline-flex items-center justify-center rounded-lg border border-primary px-7 py-[15px] text-[15px] font-semibold lg:text-base"
        >
          Folytatás vendégként
        </RouterLink>
      </div>
    </form>

    <p class="flex justify-center gap-1.5 text-[15px] text-muted-foreground">
      Nincs még fiókod?
      <button type="button" class="switch-link" @click="emit('open-register')">
        Regisztráció
      </button>
    </p>
  </div>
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
  @apply w-full rounded-lg border border-border bg-card px-4 py-[15px] text-[15px] outline-none placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30 lg:text-base;
}

.switch-link {
  @apply cursor-pointer font-semibold text-foreground lg:underline lg:underline-offset-2;
}
</style>