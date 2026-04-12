import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { AdminUser } from '../models/user'
import { userService } from '../services/user.service'

export const useAdminUserStore = defineStore('admin-users', () => {
  const users = ref<AdminUser[]>([])
  const user = ref<AdminUser | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function fetchAll() {
    loading.value = true
    error.value = null
    try {
      users.value = await userService.getAll()
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load users'
      throw e
    } finally {
      loading.value = false
    }
  }

  async function fetchById(id: number) {
    loading.value = true
    error.value = null
    try {
      user.value = await userService.getById(id)
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load user'
      throw e
    } finally {
      loading.value = false
    }
  }

  async function create(data: any) {
    await userService.create(data)
    await fetchAll()
  }

  async function update(id: number, data: any) {
    await userService.update(id, data)
    await fetchAll()
  }

  async function remove(id: number) {
    await userService.delete(id)
    await fetchAll()
  }

  return { users, user, loading, error, fetchAll, fetchById, create, update, remove }
})

