<script setup lang="ts">
import { onMounted } from 'vue'
import { storeToRefs } from 'pinia'
import { useDriverStore } from '../stores/driverStore'
import { Icon } from '@iconify/vue'

const driverStore = useDriverStore()
const { drivers, loading } = storeToRefs(driverStore)

async function deleteDriver(id: number) {
  if (confirm('Are you sure?')) {
    await driverStore.remove(id)
  }
}

onMounted(() => driverStore.fetchAll())
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Drivers</h1>
      <router-link
        to="/drivers/add"
        class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
      >
        <Icon icon="mdi:plus" />
        Add Driver
      </router-link>
    </div>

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
          <tr v-if="loading">
            <td class="px-6 py-4" colspan="5">Loading...</td>
          </tr>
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
              <router-link
                :to="`/drivers/${driver.id}`"
                class="text-blue-600 hover:text-blue-900 inline-flex"
              >
                <Icon icon="mdi:eye" />
              </router-link>
              <button @click="deleteDriver(driver.id)" class="text-red-600 hover:text-red-900">
                <Icon icon="mdi:delete" />
              </button>
            </td>
          </tr>
          <tr v-if="!loading && drivers.length === 0">
            <td class="px-6 py-4" colspan="5">No drivers found.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
