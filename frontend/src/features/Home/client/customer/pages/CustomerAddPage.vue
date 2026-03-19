<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useCustomerStore } from '../stores/customerStore'
import CustomerForm from '../components/CustomerForm.vue'
import type { Customer } from '../models/customer'

const router = useRouter()
const customerStore = useCustomerStore()

const saving = ref(false)

async function createCustomer(data: Partial<Customer>) {
  saving.value = true
  try {
    await customerStore.create(data)
    router.push('/customers')
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Add Customer</h1>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-sm">
      <CustomerForm
        submit-text="Create"
        :loading="saving"
        @submit="createCustomer"
        @cancel="router.push('/customers')"
      />
    </div>
  </div>
</template>

