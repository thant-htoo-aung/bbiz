import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { Invoice } from '../models/invoice'
import { invoiceService } from '../services/invoice.service'

export const useInvoiceStore = defineStore('invoice', () => {
  const invoices = ref<Invoice[]>([])
  const invoice = ref<Invoice | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function fetchAll() {
    loading.value = true
    error.value = null
    try {
      invoices.value = await invoiceService.getAll()
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load invoices'
      throw e
    } finally {
      loading.value = false
    }
  }

  async function fetchById(id: number) {
    loading.value = true
    error.value = null
    try {
      invoice.value = await invoiceService.getById(id)
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load invoice'
      throw e
    } finally {
      loading.value = false
    }
  }

  async function create(data: Partial<Invoice>) {
    await invoiceService.create(data)
    await fetchAll()
  }

  async function update(id: number, data: Partial<Invoice>) {
    await invoiceService.update(id, data)
    await fetchAll()
  }

  async function remove(id: number) {
    await invoiceService.delete(id)
    await fetchAll()
  }

  return { invoices, invoice, loading, error, fetchAll, fetchById, create, update, remove }
})

