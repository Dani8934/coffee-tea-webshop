import { createRouter, createWebHistory } from 'vue-router'
import { setTitle } from '@/router/guards/SetTitleGuard.mjs'
import { routes } from 'vue-router/auto-routes'
import { requireAdmin } from '@/router/guards/AdminGuard.mjs'

export const router = createRouter({
  history: createWebHistory(),
  routes
})

router.beforeEach(requireAdmin)
router.beforeEach(setTitle)
