<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { carService } from '@/features/Home/client/car/services/car.service'
import { Icon } from '@iconify/vue'

const cars = ref<any[]>([])
const loading = ref(false)
const showForm = ref(false)
const editingId = ref<number | null>(null)
const form = ref({
  plate_number: '',
  model: '',
  type: '',
  color: '',
  status: 'available',
})

async function fetchCars() {
  loading.value = true
  try {
    cars.value = await carService.getAll()
  } finally {
    loading.value = false
  }
}

async function saveCar() {
  if (editingId.value) {
    await carService.update(editingId.value, form.value)
  } else {
    await carService.create(form.value)
  }
  cancelForm()
  await fetchCars()
}

function editCar(car: any) {
  editingId.value = car.id
  form.value = { ...car }
  showForm.value = true
}

async function deleteCar(id: number) {
  if (confirm('Are you sure?')) {
    await carService.delete(id)
    await fetchCars()
  }
}

function cancelForm() {
  showForm.value = false
  editingId.value = null
  form.value = { plate_number: '', model: '', type: '', color: '', status: 'available' }
}

onMounted(fetchCars)
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Car Management</h1>
      <button
        v-if="!showForm"
        @click="showForm = true"
        class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
      >
        <Icon icon="mdi:plus" />
        Add Car
      </button>
    </div>

    <!-- Form Area -->
    <div v-if="showForm" class="rounded-lg bg-white p-6 shadow-sm">
      <h2 class="mb-4 text-xl font-semibold">{{ editingId ? 'Edit' : 'Add' }} Car</h2>
      <form @submit.prevent="saveCar" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        <div>
          <label class="block text-sm font-medium text-gray-700">Plate Number</label>
          <input
            v-model="form.plate_number"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Model</label>
          <input
            v-model="form.model"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Type</label>
          <input
            v-model="form.type"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Color</label>
          <input
            v-model="form.color"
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
            <option value="in-use">In Use</option>
            <option value="maintenance">Maintenance</option>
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
              Plate
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Model
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Type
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
          <tr v-for="car in cars" :key="car.id">
            <td class="px-6 py-4 whitespace-nowrap">{{ car.plate_number }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ car.model }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ car.type }} ({{ car.color }})</td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span
                :class="
                  car.status === 'available'
                    ? 'bg-green-100 text-green-800'
                    : 'bg-red-100 text-red-800'
                "
                class="rounded-full px-2 text-xs font-semibold leading-5"
              >
                {{ car.status }}
              </span>
            </td>
            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
              <button @click="editCar(car)" class="text-blue-600 hover:text-blue-900">
                <Icon icon="mdi:pencil" />
              </button>
              <button @click="deleteCar(car.id)" class="text-red-600 hover:text-red-900">
                <Icon icon="mdi:delete" />
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
