import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { Item } from '../models/item'
import { inventoryService } from '../services/inventory.service'

export const useInventoryStore = defineStore('inventory', () => {
  const items = ref<Item[]>([])
  const item = ref<Item | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function fetchAll() {
    loading.value = true
    error.value = null
    try {
      items.value = await inventoryService.getAll()
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load inventory'
      throw e
    } finally {
      loading.value = false
    }
  }

  async function create(data: Partial<Item>) {
    await inventoryService.create(data)
    await fetchAll()
  }

  async function update(id: number, data: Partial<Item>) {
    await inventoryService.update(id, data)
    await fetchAll()
  }

  async function remove(id: number) {
    await inventoryService.delete(id)
    await fetchAll()
  }

  async function fetchById(id: number) {
    loading.value = true
    error.value = null
    try {
      item.value = await inventoryService.getById(id)
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load item'
      throw e
    } finally {
      loading.value = false
    }
  }

  return { items, item, loading, error, fetchAll, fetchById, create, update, remove }
})
