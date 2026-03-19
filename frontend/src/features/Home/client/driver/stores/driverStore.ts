import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { Driver } from '../models/driver'
import { driverService } from '../services/driver.service'

export const useDriverStore = defineStore('driver', () => {
  const drivers = ref<Driver[]>([])
  const driver = ref<Driver | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function fetchAll() {
    loading.value = true
    error.value = null
    try {
      drivers.value = await driverService.getAll()
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load drivers'
      throw e
    } finally {
      loading.value = false
    }
  }

  async function create(data: Partial<Driver>) {
    await driverService.create(data)
    await fetchAll()
  }

  async function update(id: number, data: Partial<Driver>) {
    await driverService.update(id, data)
    await fetchAll()
  }

  async function remove(id: number) {
    await driverService.delete(id)
    await fetchAll()
  }

  async function fetchById(id: number) {
    loading.value = true
    error.value = null
    try {
      driver.value = await driverService.getById(id)
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load driver'
      throw e
    } finally {
      loading.value = false
    }
  }

  return { drivers, driver, loading, error, fetchAll, fetchById, create, update, remove }
})
