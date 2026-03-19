import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { Tracking } from '../models/tracking'
import { trackingService } from '../services/tracking.service'

export const useTrackingStore = defineStore('tracking', () => {
  const trackings = ref<Tracking[]>([])
  const tracking = ref<Tracking | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function fetchAll() {
    loading.value = true
    error.value = null
    try {
      trackings.value = await trackingService.getAll()
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load trackings'
      throw e
    } finally {
      loading.value = false
    }
  }

  async function fetchById(id: number) {
    loading.value = true
    error.value = null
    try {
      tracking.value = await trackingService.getById(id)
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load tracking'
      throw e
    } finally {
      loading.value = false
    }
  }

  async function create(data: Partial<Tracking>) {
    await trackingService.create(data)
    await fetchAll()
  }

  async function update(id: number, data: Partial<Tracking>) {
    await trackingService.update(id, data)
    await fetchAll()
  }

  async function remove(id: number) {
    await trackingService.delete(id)
    await fetchAll()
  }

  return { trackings, tracking, loading, error, fetchAll, fetchById, create, update, remove }
})
