<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useInventoryStore } from '../stores/inventoryStore'
import ItemForm from '../components/ItemForm.vue'
import type { Item } from '../models/item'

const router = useRouter()
const inventoryStore = useInventoryStore()

const saving = ref(false)

async function createItem(data: Partial<Item>) {
  saving.value = true
  try {
    await inventoryStore.create(data)
    router.push('/inventory')
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Add Item</h1>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-sm">
      <ItemForm
        submit-text="Create"
        :loading="saving"
        @submit="createItem"
        @cancel="router.push('/inventory')"
      />
    </div>
  </div>
</template>
