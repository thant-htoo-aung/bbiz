<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import { useRoute, useRouter } from 'vue-router'
import { Icon } from '@iconify/vue'
import { useCustomerStore } from '../stores/customerStore'
import CustomerForm from '../components/CustomerForm.vue'
import type { Customer } from '../models/customer'

const route = useRoute()
const router = useRouter()
const customerStore = useCustomerStore()
const { customer, loading } = storeToRefs(customerStore)

const id = computed(() => Number(route.params.id))
const editing = ref(false)
const saving = ref(false)

async function load() {
  if (!Number.isFinite(id.value)) return
  await customerStore.fetchById(id.value)
}

async function save(data: Partial<Customer>) {
  if (!customer.value) return
  saving.value = true
  try {
    await customerStore.update(customer.value.id, data)
    await customerStore.fetchById(customer.value.id)
    editing.value = false
  } finally {
    saving.value = false
  }
}

async function remove() {
  if (!customer.value) return
  if (!confirm('Are you sure?')) return
  await customerStore.remove(customer.value.id)
  router.push('/customers')
}

onMounted(load)
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Customer Detail</h1>
      <div class="flex items-center gap-2">
        <button
          type="button"
          class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50"
          @click="router.push('/customers')"
        >
          Back
        </button>
        <button
          v-if="customer && !editing"
          type="button"
          class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
          @click="editing = true"
        >
          <Icon icon="mdi:pencil" />
          Edit
        </button>
        <button
          v-if="customer"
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

    <div v-else-if="customer" class="space-y-6">
      <div v-if="editing" class="rounded-lg bg-white p-6 shadow-sm">
        <CustomerForm
          :value="customer"
          submit-text="Save"
          :loading="saving"
          @submit="save"
          @cancel="editing = false"
        />
      </div>

      <div v-else class="rounded-lg bg-white p-6 shadow-sm space-y-4">
        <div>
          <div class="text-sm font-medium text-gray-500">Name</div>
          <div class="text-lg font-semibold text-gray-900">{{ customer.name }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Email</div>
          <div class="text-gray-900">{{ customer.email ?? '-' }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Phone</div>
          <div class="text-gray-900">{{ customer.phone ?? '-' }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Address</div>
          <div class="text-gray-900 whitespace-pre-wrap">{{ customer.address ?? '-' }}</div>
        </div>
      </div>
    </div>

    <div v-else class="rounded-lg bg-white p-6 shadow-sm">Not found.</div>
  </div>
</template>

