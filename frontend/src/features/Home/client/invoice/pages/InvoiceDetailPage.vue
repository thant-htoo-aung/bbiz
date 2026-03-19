<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import { useRoute, useRouter } from 'vue-router'
import { Icon } from '@iconify/vue'
import { useInvoiceStore } from '../stores/invoiceStore'
import InvoiceForm from '../components/InvoiceForm.vue'
import type { Invoice } from '../models/invoice'

const route = useRoute()
const router = useRouter()
const invoiceStore = useInvoiceStore()
const { invoice, loading } = storeToRefs(invoiceStore)

const id = computed(() => Number(route.params.id))
const editing = ref(false)
const saving = ref(false)

async function load() {
  if (!Number.isFinite(id.value)) return
  await invoiceStore.fetchById(id.value)
}

async function save(data: Partial<Invoice>) {
  if (!invoice.value) return
  saving.value = true
  try {
    await invoiceStore.update(invoice.value.id, data)
    await invoiceStore.fetchById(invoice.value.id)
    editing.value = false
  } finally {
    saving.value = false
  }
}

async function remove() {
  if (!invoice.value) return
  if (!confirm('Are you sure?')) return
  await invoiceStore.remove(invoice.value.id)
  router.push('/invoices')
}

onMounted(load)
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Invoice Detail</h1>
      <div class="flex items-center gap-2">
        <button
          type="button"
          class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50"
          @click="router.push('/invoices')"
        >
          Back
        </button>
        <button
          v-if="invoice && !editing"
          type="button"
          class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
          @click="editing = true"
        >
          <Icon icon="mdi:pencil" />
          Edit
        </button>
        <button
          v-if="invoice"
          type="button"
          class="flex items-center gap-2 rounded-md bg-red-600 px-4 py-2 text-white hover:bg-red-700"
          @click="remove"
        >
          <Icon icon="mdi:delete" />
          Delete
        </button>
      </div>
    </div>

    <div v-if="loading" class="rounded-lg bg-white p-6 shadow-sm">Loading...</div>

    <div v-else-if="invoice" class="space-y-6">
      <div v-if="editing" class="rounded-lg bg-white p-6 shadow-sm">
        <InvoiceForm
          :value="invoice"
          submit-text="Save"
          :loading="saving"
          @submit="save"
          @cancel="editing = false"
        />
      </div>

      <div v-else class="rounded-lg bg-white p-6 shadow-sm space-y-4">
        <div>
          <div class="text-sm font-medium text-gray-500">Invoice Number</div>
          <div class="text-lg font-semibold text-gray-900">{{ invoice.invoice_number }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Customer ID</div>
          <div class="text-gray-900">{{ invoice.customer_id ?? '-' }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Issue Date</div>
          <div class="text-gray-900">{{ invoice.issue_date }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Due Date</div>
          <div class="text-gray-900">{{ invoice.due_date ?? '-' }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Status</div>
          <div class="text-gray-900">{{ invoice.status }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Total</div>
          <div class="text-gray-900">{{ invoice.total }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Notes</div>
          <div class="text-gray-900 whitespace-pre-wrap">{{ invoice.notes ?? '-' }}</div>
        </div>
      </div>
    </div>

    <div v-else class="rounded-lg bg-white p-6 shadow-sm">Not found.</div>
  </div>
</template>

