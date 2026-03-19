<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { customerService } from '@/features/Home/client/customer/services/customer.service'
import { Icon } from '@iconify/vue'

const customers = ref<any[]>([])
const loading = ref(false)
const showForm = ref(false)
const editingId = ref<number | null>(null)
const form = ref({
  name: '',
  email: '',
  phone: '',
  address: '',
})

async function fetchCustomers() {
  loading.value = true
  try {
    customers.value = await customerService.getAll()
  } finally {
    loading.value = false
  }
}

async function saveCustomer() {
  if (editingId.value) {
    await customerService.update(editingId.value, form.value)
  } else {
    await customerService.create(form.value)
  }
  cancelForm()
  await fetchCustomers()
}

function editCustomer(customer: any) {
  editingId.value = customer.id
  form.value = { ...customer }
  showForm.value = true
}

async function deleteCustomer(id: number) {
  if (confirm('Are you sure?')) {
    await customerService.delete(id)
    await fetchCustomers()
  }
}

function cancelForm() {
  showForm.value = false
  editingId.value = null
  form.value = { name: '', email: '', phone: '', address: '' }
}

onMounted(fetchCustomers)
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Customer Management</h1>
      <button
        v-if="!showForm"
        @click="showForm = true"
        class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
      >
        <Icon icon="mdi:plus" />
        Add Customer
      </button>
    </div>

    <!-- Form Area -->
    <div v-if="showForm" class="rounded-lg bg-white p-6 shadow-sm">
      <h2 class="mb-4 text-xl font-semibold">{{ editingId ? 'Edit' : 'Add' }} Customer</h2>
      <form
        @submit.prevent="saveCustomer"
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
          <label class="block text-sm font-medium text-gray-700">Email</label>
          <input
            v-model="form.email"
            type="email"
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
        <div class="md:col-span-2 lg:col-span-3">
          <label class="block text-sm font-medium text-gray-700">Address</label>
          <textarea
            v-model="form.address"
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
          <tr v-for="customer in customers" :key="customer.id">
            <td class="px-6 py-4 whitespace-nowrap">{{ customer.name }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ customer.email }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ customer.phone }}</td>
            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
              <button @click="editCustomer(customer)" class="text-blue-600 hover:text-blue-900">
                <Icon icon="mdi:pencil" />
              </button>
              <button @click="deleteCustomer(customer.id)" class="text-red-600 hover:text-red-900">
                <Icon icon="mdi:delete" />
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
