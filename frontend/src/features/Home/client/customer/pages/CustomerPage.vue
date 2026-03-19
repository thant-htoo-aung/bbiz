<script setup lang="ts">
import { onMounted } from 'vue'
import { storeToRefs } from 'pinia'
import { useCustomerStore } from '../stores/customerStore'
import { Icon } from '@iconify/vue'

const customerStore = useCustomerStore()
const { customers, loading } = storeToRefs(customerStore)

async function deleteCustomer(id: number) {
  if (confirm('Are you sure?')) {
    await customerStore.remove(id)
  }
}

onMounted(() => customerStore.fetchAll())
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Customers</h1>
      <router-link
        to="/customers/add"
        class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
      >
        <Icon icon="mdi:plus" />
        Add Customer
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
              Email
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Phone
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
            <td class="px-6 py-4" colspan="4">Loading...</td>
          </tr>
          <tr v-for="customer in customers" :key="customer.id">
            <td class="px-6 py-4 whitespace-nowrap">{{ customer.name }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ customer.email }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ customer.phone }}</td>
            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
              <router-link
                :to="`/customers/${customer.id}`"
                class="text-blue-600 hover:text-blue-900 inline-flex"
              >
                <Icon icon="mdi:eye" />
              </router-link>
              <button @click="deleteCustomer(customer.id)" class="text-red-600 hover:text-red-900">
                <Icon icon="mdi:delete" />
              </button>
            </td>
          </tr>
          <tr v-if="!loading && customers.length === 0">
            <td class="px-6 py-4" colspan="4">No customers found.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
