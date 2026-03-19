<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useDriverStore } from '../stores/driverStore'
import DriverForm from '../components/DriverForm.vue'
import type { Driver } from '../models/driver'

const router = useRouter()
const driverStore = useDriverStore()

const saving = ref(false)

async function createDriver(data: Partial<Driver>) {
  saving.value = true
  try {
    await driverStore.create(data)
    router.push('/drivers')
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Add Driver</h1>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-sm">
      <DriverForm
        submit-text="Create"
        :loading="saving"
        @submit="createDriver"
        @cancel="router.push('/drivers')"
      />
    </div>
  </div>
</template>

