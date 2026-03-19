<script setup lang="ts">
import { onMounted } from 'vue'
import { storeToRefs } from 'pinia'
import { useCarStore } from '../stores/carStore'
import { Icon } from '@iconify/vue'

const carStore = useCarStore()
const { cars, loading } = storeToRefs(carStore)

async function deleteCar(id: number) {
  if (confirm('Are you sure?')) {
    await carStore.remove(id)
  }
}

onMounted(() => carStore.fetchAll())
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Cars</h1>
      <router-link
        to="/cars/add"
        class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
      >
        <Icon icon="mdi:plus" />
        Add Car
      </router-link>
    </div>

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
          <tr v-if="loading">
            <td class="px-6 py-4" colspan="5">Loading...</td>
          </tr>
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
              <router-link
                :to="`/cars/${car.id}`"
                class="text-blue-600 hover:text-blue-900 inline-flex"
              >
                <Icon icon="mdi:eye" />
              </router-link>
              <button @click="deleteCar(car.id)" class="text-red-600 hover:text-red-900">
                <Icon icon="mdi:delete" />
              </button>
            </td>
          </tr>
          <tr v-if="!loading && cars.length === 0">
            <td class="px-6 py-4" colspan="5">No cars found.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
