<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { inventoryService } from '@/features/Home/client/inventory/services/inventory.service'
import { Icon } from '@iconify/vue'

const items = ref<any[]>([])
const loading = ref(false)
const showForm = ref(false)
const editingId = ref<number | null>(null)
const form = ref({
  name: '',
  description: '',
  quantity: 0,
  unit: 'pcs',
})

async function fetchItems() {
  loading.value = true
  try {
    items.value = await inventoryService.getAll()
  } finally {
    loading.value = false
  }
}

async function saveItem() {
  if (editingId.value) {
    await inventoryService.update(editingId.value, form.value)
  } else {
    await inventoryService.create(form.value)
  }
  cancelForm()
  await fetchItems()
}

function editItem(item: any) {
  editingId.value = item.id
  form.value = { ...item }
  showForm.value = true
}

async function deleteItem(id: number) {
  if (confirm('Are you sure?')) {
    await inventoryService.delete(id)
    await fetchItems()
  }
}

function cancelForm() {
  showForm.value = false
  editingId.value = null
  form.value = { name: '', description: '', quantity: 0, unit: 'pcs' }
}

onMounted(fetchItems)
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Inventory Management</h1>
      <button
        v-if="!showForm"
        @click="showForm = true"
        class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
      >
        <Icon icon="mdi:plus" />
        Add Item
      </button>
    </div>

    <!-- Form Area -->
    <div v-if="showForm" class="rounded-lg bg-white p-6 shadow-sm">
      <h2 class="mb-4 text-xl font-semibold">{{ editingId ? 'Edit' : 'Add' }} Item</h2>
      <form @submit.prevent="saveItem" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        <div>
          <label class="block text-sm font-medium text-gray-700">Item Name</label>
          <input
            v-model="form.name"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Quantity</label>
          <input
            v-model.number="form.quantity"
            type="number"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Unit</label>
          <input
            v-model="form.unit"
            placeholder="e.g. pcs, kg, box"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />
        </div>
        <div class="md:col-span-2 lg:col-span-3">
          <label class="block text-sm font-medium text-gray-700">Description</label>
          <textarea
            v-model="form.description"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          ></textarea>
        </div>
        <div class="md:col-span-2 lg:col-span-3 flex justify-end gap-2">
          <button
            type="button"
            @click="cancelForm"
            class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50"
          >
            Cancel
          </button>
          <button
            type="submit"
            class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
          >
            Save
          </button>
        </div>
      </form>
    </div>

    <!-- List Area -->
    <div class="rounded-lg bg-white shadow-sm overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Name
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Description
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Stock
            </th>
            <th
              class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Actions
            </th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-for="item in items" :key="item.id">
            <td class="px-6 py-4 whitespace-nowrap font-medium">{{ item.name }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ item.description }}</td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span
                :class="item.quantity > 10 ? 'text-green-600' : 'text-red-600'"
                class="font-bold"
              >
                {{ item.quantity }} {{ item.unit }}
              </span>
            </td>
            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
              <button @click="editItem(item)" class="text-blue-600 hover:text-blue-900">
                <Icon icon="mdi:pencil" />
              </button>
              <button @click="deleteItem(item.id)" class="text-red-600 hover:text-red-900">
                <Icon icon="mdi:delete" />
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
