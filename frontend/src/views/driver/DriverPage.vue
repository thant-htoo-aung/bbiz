<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { driverService } from '@/features/Home/client/driver/services/driver.service'
import { Icon } from '@iconify/vue'

const drivers = ref<any[]>([])
const loading = ref(false)
const showForm = ref(false)
const editingId = ref<number | null>(null)
const form = ref({
  name: '',
  phone: '',
  license_number: '',
  status: 'available',
})

async function fetchDrivers() {
  loading.value = true
  try {
    drivers.value = await driverService.getAll()
  } finally {
    loading.value = false
  }
}

async function saveDriver() {
  if (editingId.value) {
    await driverService.update(editingId.value, form.value)
  } else {
    await driverService.create(form.value)
  }
  cancelForm()
  await fetchDrivers()
}

function editDriver(driver: any) {
  editingId.value = driver.id
  form.value = { ...driver }
  showForm.value = true
}

async function deleteDriver(id: number) {
  if (confirm('Are you sure?')) {
    await driverService.delete(id)
    await fetchDrivers()
  }
}

function cancelForm() {
  showForm.value = false
  editingId.value = null
  form.value = { name: '', phone: '', license_number: '', status: 'available' }
}

onMounted(fetchDrivers)
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Driver Management</h1>
      <button
        v-if="!showForm"
        @click="showForm = true"
        class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
      >
        <Icon icon="mdi:plus" />
        Add Driver
      </button>
    </div>

    <!-- Form Area -->
    <div v-if="showForm" class="rounded-lg bg-white p-6 shadow-sm">
      <h2 class="mb-4 text-xl font-semibold">{{ editingId ? 'Edit' : 'Add' }} Driver</h2>
      <form
        @submit.prevent="saveDriver"
        class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3"
      >
        <div>
          <label class="block text-sm font-medium text-gray-700">Name</label>
          <input
            v-model="form.name"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Phone</label>
          <input
            v-model="form.phone"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">License Number</label>
          <input
            v-model="form.license_number"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Status</label>
          <select
            v-model="form.status"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          >
            <option value="available">Available</option>
            <option value="on-trip">On Trip</option>
            <option value="off-duty">Off Duty</option>
          </select>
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
              Phone
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              License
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
          <tr v-for="driver in drivers" :key="driver.id">
            <td class="px-6 py-4 whitespace-nowrap">{{ driver.name }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ driver.phone }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ driver.license_number }}</td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span
                :class="
                  driver.status === 'available'
                    ? 'bg-green-100 text-green-800'
                    : 'bg-red-100 text-red-800'
                "
                class="rounded-full px-2 text-xs font-semibold leading-5"
              >
                {{ driver.status }}
              </span>
            </td>
            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
              <button @click="editDriver(driver)" class="text-blue-600 hover:text-blue-900">
                <Icon icon="mdi:pencil" />
              </button>
              <button @click="deleteDriver(driver.id)" class="text-red-600 hover:text-red-900">
                <Icon icon="mdi:delete" />
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
