<script setup lang="ts">
import { onMounted } from 'vue'
import { storeToRefs } from 'pinia'
import { Icon } from '@iconify/vue'
import { useInvoiceStore } from '../stores/invoiceStore'

const invoiceStore = useInvoiceStore()
const { invoices, loading } = storeToRefs(invoiceStore)

async function deleteInvoice(id: number) {
  if (confirm('Are you sure?')) {
    await invoiceStore.remove(id)
  }
}

onMounted(() => invoiceStore.fetchAll())
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Invoices</h1>
      <router-link
        to="/invoices/add"
        class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
      >
        <Icon icon="mdi:plus" />
        Add Invoice
      </router-link>
    </div>

    <div class="rounded-lg bg-white shadow-sm overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Number
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Issue Date
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Status
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Total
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
          <tr v-for="invoice in invoices" :key="invoice.id">
            <td class="px-6 py-4 whitespace-nowrap">{{ invoice.invoice_number }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ invoice.issue_date }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ invoice.status }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ invoice.total }}</td>
            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
              <router-link
                :to="`/invoices/${invoice.id}`"
                class="text-blue-600 hover:text-blue-900 inline-flex"
              >
                <Icon icon="mdi:eye" />
              </router-link>
              <button @click="deleteInvoice(invoice.id)" class="text-red-600 hover:text-red-900">
                <Icon icon="mdi:delete" />
              </button>
            </td>
          </tr>
          <tr v-if="!loading && invoices.length === 0">
            <td class="px-6 py-4" colspan="5">No invoices found.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
