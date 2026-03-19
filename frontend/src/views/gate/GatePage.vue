<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { gateService } from '@/features/Home/client/gate/services/gate.service'
import { Icon } from '@iconify/vue'

const gates = ref<any[]>([])
const loading = ref(false)
const showForm = ref(false)
const editingId = ref<number | null>(null)
const form = ref({
  name: '',
  location: '',
  status: 'active',
})

async function fetchGates() {
  loading.value = true
  try {
    gates.value = await gateService.getAll()
  } finally {
    loading.value = false
  }
}

async function saveGate() {
  if (editingId.value) {
    await gateService.update(editingId.value, form.value)
  } else {
    await gateService.create(form.value)
  }
  cancelForm()
  await fetchGates()
}

function editGate(gate: any) {
  editingId.value = gate.id
  form.value = { ...gate }
  showForm.value = true
}

async function deleteGate(id: number) {
  if (confirm('Are you sure?')) {
    await gateService.delete(id)
    await fetchGates()
  }
}

function cancelForm() {
  showForm.value = false
  editingId.value = null
  form.value = { name: '', location: '', status: 'active' }
}

onMounted(fetchGates)
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Gate Management</h1>
      <button
        v-if="!showForm"
        @click="showForm = true"
        class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
      >
        <Icon icon="mdi:plus" />
        Add Gate
      </button>
    </div>

    <!-- Form Area -->
    <div v-if="showForm" class="rounded-lg bg-white p-6 shadow-sm">
      <h2 class="mb-4 text-xl font-semibold">{{ editingId ? 'Edit' : 'Add' }} Gate</h2>
      <form @submit.prevent="saveGate" class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div>
          <label class="block text-sm font-medium text-gray-700">Gate Name</label>
          <input
            v-model="form.name"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Location</label>
          <input
            v-model="form.location"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Status</label>
          <select
            v-model="form.status"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          >
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
        <div class="md:col-span-2 flex justify-end gap-2">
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
              Location
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Status
            </th>
            <th
              class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Actions
            </th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-for="gate in gates" :key="gate.id">
            <td class="px-6 py-4 whitespace-nowrap">{{ gate.name }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ gate.location }}</td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span
                :class="
                  gate.status === 'active'
                    ? 'bg-green-100 text-green-800'
                    : 'bg-red-100 text-red-800'
                "
                class="rounded-full px-2 text-xs font-semibold leading-5"
              >
                {{ gate.status }}
              </span>
            </td>
            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
              <button @click="editGate(gate)" class="text-blue-600 hover:text-blue-900">
                <Icon icon="mdi:pencil" />
              </button>
              <button @click="deleteGate(gate.id)" class="text-red-600 hover:text-red-900">
                <Icon icon="mdi:delete" />
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
