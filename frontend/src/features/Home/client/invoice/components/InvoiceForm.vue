<script setup lang="ts">
import { ref, watch } from 'vue'
import type { Invoice } from '../models/invoice'

const props = withDefaults(
  defineProps<{
    value?: Partial<Invoice>
    submitText?: string
    loading?: boolean
    showCancel?: boolean
  }>(),
  {
    value: () => ({}),
    submitText: 'Save',
    loading: false,
    showCancel: true,
  },
)

const emit = defineEmits<{
  (e: 'submit', value: Partial<Invoice>): void
  (e: 'cancel'): void
}>()

const form = ref<Partial<Invoice>>({
  invoice_number: '',
  customer_id: null,
  issue_date: '',
  due_date: '',
  status: 'draft',
  total: 0,
  notes: '',
})

watch(
  () => props.value,
  (v) => {
    form.value = {
      invoice_number: '',
      customer_id: null,
      issue_date: '',
      due_date: '',
      status: 'draft',
      total: 0,
      notes: '',
      ...v,
    }
  },
  { immediate: true, deep: true },
)

function submit() {
  const payload: Partial<Invoice> = {
    ...form.value,
    customer_id:
      form.value.customer_id === null || form.value.customer_id === undefined
        ? null
        : Number(form.value.customer_id),
    total:
      form.value.total === undefined || form.value.total === null ? 0 : Number(form.value.total),
  }
  emit('submit', payload)
}
</script>

<template>
  <form @submit.prevent="submit" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
    <div>
      <label class="block text-sm font-medium text-gray-700">Invoice Number</label>
      <input
        v-model="form.invoice_number"
        required
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Customer ID</label>
      <input
        v-model="form.customer_id"
        type="number"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Issue Date</label>
      <input
        v-model="form.issue_date"
        type="date"
        required
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Due Date</label>
      <input
        v-model="form.due_date"
        type="date"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Status</label>
      <select
        v-model="form.status"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      >
        <option value="draft">Draft</option>
        <option value="sent">Sent</option>
        <option value="paid">Paid</option>
        <option value="cancelled">Cancelled</option>
      </select>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Total</label>
      <input
        v-model="form.total"
        type="number"
        step="0.01"
        min="0"
        required
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      />
    </div>

    <div class="md:col-span-2 lg:col-span-3">
      <label class="block text-sm font-medium text-gray-700">Notes</label>
      <textarea
        v-model="form.notes"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      ></textarea>
    </div>

    <div class="md:col-span-2 lg:col-span-3 flex justify-end gap-2">
      <button
        v-if="showCancel"
        type="button"
        @click="$emit('cancel')"
        class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50"
      >
        Cancel
      </button>
      <button
        type="submit"
        :disabled="loading"
        class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60"
      >
        {{ submitText }}
      </button>
    </div>
  </form>
</template>
