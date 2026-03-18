import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { Customer } from '../models/customer'
import { customerService } from '../services/customer.service'

export const useCustomerStore = defineStore('customer', () => {
  const customers = ref<Customer[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function fetchAll() {
    loading.value = true
    error.value = null
    try {
      customers.value = await customerService.getAll()
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load customers'
      throw e
    } finally {
      loading.value = false
    }
  }

  async function create(data: Partial<Customer>) {
    await customerService.create(data)
    await fetchAll()
  }

  async function update(id: number, data: Partial<Customer>) {
    await customerService.update(id, data)
    await fetchAll()
  }

  async function remove(id: number) {
    await customerService.delete(id)
    await fetchAll()
  }

  return { customers, loading, error, fetchAll, create, update, remove }
})

