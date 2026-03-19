<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import { useRoute, useRouter } from 'vue-router'
import { Icon } from '@iconify/vue'
import { useDriverStore } from '../stores/driverStore'
import DriverForm from '../components/DriverForm.vue'
import type { Driver } from '../models/driver'

const route = useRoute()
const router = useRouter()
const driverStore = useDriverStore()
const { driver, loading } = storeToRefs(driverStore)

const id = computed(() => Number(route.params.id))
const editing = ref(false)
const saving = ref(false)

async function load() {
  if (!Number.isFinite(id.value)) return
  await driverStore.fetchById(id.value)
}

async function save(data: Partial<Driver>) {
  if (!driver.value) return
  saving.value = true
  try {
    await driverStore.update(driver.value.id, data)
    await driverStore.fetchById(driver.value.id)
    editing.value = false
  } finally {
    saving.value = false
  }
}

async function remove() {
  if (!driver.value) return
  if (!confirm('Are you sure?')) return
  await driverStore.remove(driver.value.id)
  router.push('/drivers')
}

onMounted(load)
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Driver Detail</h1>
      <div class="flex items-center gap-2">
        <button
          type="button"
          class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50"
          @click="router.push('/drivers')"
        >
          Back
        </button>
        <button
          v-if="driver && !editing"
          type="button"
          class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
          @click="editing = true"
        >
          <Icon icon="mdi:pencil" />
          Edit
        </button>
        <button
          v-if="driver"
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

    <div v-else-if="driver" class="space-y-6">
      <div v-if="editing" class="rounded-lg bg-white p-6 shadow-sm">
        <DriverForm
          :value="driver"
          submit-text="Save"
          :loading="saving"
          @submit="save"
          @cancel="editing = false"
        />
      </div>

      <div v-else class="rounded-lg bg-white p-6 shadow-sm space-y-4">
        <div>
          <div class="text-sm font-medium text-gray-500">Name</div>
          <div class="text-lg font-semibold text-gray-900">{{ driver.name }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Phone</div>
          <div class="text-gray-900">{{ driver.phone ?? '-' }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">License Number</div>
          <div class="text-gray-900">{{ driver.license_number }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Status</div>
          <div class="text-gray-900">{{ driver.status }}</div>
        </div>
      </div>
    </div>

    <div v-else class="rounded-lg bg-white p-6 shadow-sm">Not found.</div>
  </div>
</template>

