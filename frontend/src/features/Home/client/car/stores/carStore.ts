import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { Car } from '../models/car'
import { carService } from '../services/car.service'

export const useCarStore = defineStore('car', () => {
  const cars = ref<Car[]>([])
  const car = ref<Car | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function fetchAll() {
    loading.value = true
    error.value = null
    try {
      cars.value = await carService.getAll()
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load cars'
      throw e
    } finally {
      loading.value = false
    }
  }

  async function create(data: Partial<Car>) {
    await carService.create(data)
    await fetchAll()
  }

  async function update(id: number, data: Partial<Car>) {
    await carService.update(id, data)
    await fetchAll()
  }

  async function remove(id: number) {
    await carService.delete(id)
    await fetchAll()
  }

  async function fetchById(id: number) {
    loading.value = true
    error.value = null
    try {
      car.value = await carService.getById(id)
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load car'
      throw e
    } finally {
      loading.value = false
    }
  }

  return { cars, car, loading, error, fetchAll, fetchById, create, update, remove }
})
