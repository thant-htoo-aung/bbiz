import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { Customer } from '../models/customer'
import { customerService } from '../services/customer.service'

export const useCustomerStore = defineStore('customer', () => {
  const customers = ref<Customer[]>([])
  const customer = ref<Customer | null>(null)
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

  async function fetchById(id: number) {
    loading.value = true
    error.value = null
    try {
      customer.value = await customerService.getById(id)
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load customer'
      throw e
    } finally {
      loading.value = false
    }
  }

  return { customers, customer, loading, error, fetchAll, fetchById, create, update, remove }
})
