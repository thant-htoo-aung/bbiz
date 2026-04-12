import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import { authService } from '../services/auth.service'

export interface User {
  id: number
  name: string
  email: string
  role: string
  company_id?: number | null
  company_role?: 'owner' | 'admin' | 'staff' | null
  permissions?: string[]
  is_active?: boolean
}

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(null)
  const token = ref<string | null>(localStorage.getItem('auth_token'))
  const loading = ref(false)
  const error = ref<string | null>(null)

  const isAuthenticated = computed(() => !!token.value)

  async function login(credentials: any) {
    loading.value = true
    error.value = null
    try {
      const response = await authService.login(credentials)
      token.value = response.access_token
      user.value = response.user
      localStorage.setItem('auth_token', token.value as string)
      localStorage.setItem('user', JSON.stringify(user.value))
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Login failed'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function logout() {
    try {
      await authService.logout()
    } finally {
      token.value = null
      user.value = null
      localStorage.removeItem('auth_token')
      localStorage.removeItem('user')
    }
  }

  async function checkAuth() {
    if (!token.value) return
    try {
      const res = await authService.checkAuthenticated()
      user.value = res
      localStorage.setItem('user', JSON.stringify(user.value))
    } catch {
      logout()
    }
  }

  function init() {
    const storedUser = localStorage.getItem('user')
    if (storedUser) {
      user.value = JSON.parse(storedUser)
    }
  }

  return { user, token, isAuthenticated, loading, error, login, logout, checkAuth, init }
})
