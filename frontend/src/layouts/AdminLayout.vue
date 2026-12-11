<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from '@stores/AuthStore.js'

const title = import.meta.env.VITE_APP_NAME
const router = useRouter()
const auth = useAuthStore()

const navLinks = [
    { 
        label: 'Termékek', 
        to: '/admin/termekek' 
    },
    { 
        label: 'Rendelések', 
        to: '/admin/rendelesek' 
    }
]

async function handleLogout() {
  await auth.logout()
  router.push('/')
}
</script>

<template>
  <div class="flex min-h-screen flex-col bg-background lg:flex-row">
    <aside
      class="flex flex-col justify-between bg-primary px-5 py-4 text-primary-foreground lg:w-[240px] lg:shrink-0 lg:px-4 lg:py-6"
    >
      <div>
        <div class="flex items-center justify-between lg:block lg:px-3">
          <div>
            <RouterLink to="/" class="font-display text-2xl font-semibold tracking-tight text-white">
              {{ title }}
            </RouterLink>
            <p class="text-xs text-[#d9d2c7]">Admin</p>
          </div>
          <RouterLink to="/" class="text-xs text-[#d9d2c7] hover:text-white lg:hidden">
            Vissza a boltba
          </RouterLink>
        </div>

        <nav class="mt-4 flex gap-2 lg:mt-8 lg:flex-col lg:gap-1" aria-label="Admin menü">
          <RouterLink
            v-for="link of navLinks"
            :key="link.to"
            :to="link.to"
            class="rounded-lg px-3 py-2 text-sm font-medium text-[#d9d2c7] transition-colors hover:bg-white/10 hover:text-white"
            active-class="bg-white/15 text-white"
          >
            {{ link.label }}
          </RouterLink>
        </nav>
      </div>

      <div class="hidden flex-col gap-3 px-3 pt-6 lg:flex">
        <RouterLink to="/" class="text-sm text-[#d9d2c7] hover:text-white">
          Vissza a boltba
        </RouterLink>
        <button
          type="button"
          class="cursor-pointer self-start text-sm text-[#d9d2c7] hover:text-white"
          @click="handleLogout"
        >
          Kilépés
        </button>
      </div>
    </aside>

    <main class="flex-1 px-5 py-6 lg:px-12 lg:py-10">
      <slot />
    </main>
  </div>
</template>