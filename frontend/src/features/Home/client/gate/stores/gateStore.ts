import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { Gate } from '../models/gate'
import { gateService } from '../services/gate.service'

export const useGateStore = defineStore('gate', () => {
  const gates = ref<Gate[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function fetchAll() {
    loading.value = true
    error.value = null
    try {
      gates.value = await gateService.getAll()
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load gates'
      throw e
    } finally {
      loading.value = false
    }
  }

  async function create(data: Partial<Gate>) {
    await gateService.create(data)
    await fetchAll()
  }

  async function update(id: number, data: Partial<Gate>) {
    await gateService.update(id, data)
    await fetchAll()
  }

  async function remove(id: number) {
    await gateService.delete(id)
    await fetchAll()
  }

  return { gates, loading, error, fetchAll, create, update, remove }
})

