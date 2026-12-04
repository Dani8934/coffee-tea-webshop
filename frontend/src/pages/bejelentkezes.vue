<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import LoginForm from '@components/auth/LoginForm.vue'
import RegisterModal from '@components/auth/RegisterModal.vue'
import { useAuthStore } from '@stores/AuthStore.js'

const title = import.meta.env.VITE_APP_NAME
const router = useRouter()
const auth = useAuthStore()

const registerOpen = ref(false)
const loginSubmitting = ref(false)
const loginError = ref('')
const registerSubmitting = ref(false)
const registerError = ref('')

async function handleLogin(credentials) {
  loginError.value = ''
  loginSubmitting.value = true
  try {
    await auth.login(credentials)
    router.push('/')
  } catch {
    loginError.value = 'Hibás email vagy jelszó.'
  } finally {
    loginSubmitting.value = false
  }
}

async function handleRegister(payload) {
  registerError.value = ''
  registerSubmitting.value = true
  try {
    await auth.register(payload)
    registerOpen.value = false
    router.push('/')
  } catch (err) {
    registerError.value = err.response?.status === 422
      ? 'Ez az e-mail cím már foglalt.'
      : 'Nem sikerült a regisztráció.'
  } finally {
    registerSubmitting.value = false
  }
}
</script>

<template>
  <div class="flex min-h-screen flex-col bg-background lg:flex-row">
    <aside
      class="flex flex-col bg-primary px-5 pt-6 pb-8 text-primary-foreground lg:w-[620px] lg:shrink-0 lg:justify-between lg:p-16"
    >
      <RouterLink
        to="/"
        class="self-start font-display text-[28px] leading-tight font-semibold tracking-[-0.02em] text-white"
      >
        {{ title }}
      </RouterLink>

      <div class="mt-9 flex flex-col gap-3 lg:mt-0 lg:gap-4">
        <p class="font-display text-[32px] leading-[38px] font-semibold tracking-[-0.02em] text-white lg:text-[48px] lg:leading-[54px]">
          Jó kávé, jó tea, jó helyről.
        </p>
        <p class="text-[15px] leading-[22px] text-[#d9d2c7] lg:text-base lg:leading-6">
          Fiók nélkül, vendégként is böngészhetsz és kosárba tehetsz.
        </p>
      </div>
    </aside>

    <main class="flex flex-1 flex-col px-5 pt-8 pb-6 lg:items-center lg:justify-center lg:p-10">
      <LoginForm
        class="w-full lg:max-w-[400px]"
        :submitting="loginSubmitting"
        :server-error="loginError"
        @submit="handleLogin"
        @open-register="registerError = ''; registerOpen = true"
      />
    </main>

    <RegisterModal
      v-model="registerOpen"
      :submitting="registerSubmitting"
      :server-error="registerError"
      @submit="handleRegister"
    />
  </div>
</template>

<route lang="yaml">
name: bejelentkezes
meta:
  title: Bejelentkezés
</route>