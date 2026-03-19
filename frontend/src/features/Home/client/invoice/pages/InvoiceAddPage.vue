<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useInvoiceStore } from '../stores/invoiceStore'
import InvoiceForm from '../components/InvoiceForm.vue'
import type { Invoice } from '../models/invoice'

const router = useRouter()
const invoiceStore = useInvoiceStore()

const saving = ref(false)

async function createInvoice(data: Partial<Invoice>) {
  saving.value = true
  try {
    await invoiceStore.create(data)
    router.push('/invoices')
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Add Invoice</h1>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-sm">
      <InvoiceForm
        submit-text="Create"
        :loading="saving"
        @submit="createInvoice"
        @cancel="router.push('/invoices')"
      />
    </div>
  </div>
</template>

