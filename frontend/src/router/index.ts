import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../features/auth/stores/authStore'
import authRoutes, { LOGIN_ROUTE } from '../features/auth/routes'
import homeRoutes from '../features/Home/routes'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    ...authRoutes,
    ...homeRoutes,
  ]
})

router.beforeEach(async (to, _from, next) => {
  const authStore = useAuthStore()

  const title = (to.meta as any)?.title
  if (title) {
    document.title = `${title} | BBIZ`
  } else {
    document.title = 'BBIZ'
  }

  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next('/login')
  } else if ((to.meta as any)?.adminOnly && authStore.user?.role !== 'System Admin') {
    next({ name: 'dashboard' })
  } else if (to.meta.guest && authStore.isAuthenticated && to.name === LOGIN_ROUTE.name) {
    next({ name: 'dashboard' })
  } else {
    next()
  }
})

export default router
