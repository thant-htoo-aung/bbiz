<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useCarStore } from '../stores/carStore'
import CarForm from '../components/CarForm.vue'
import type { Car } from '../models/car'

const router = useRouter()
const carStore = useCarStore()

const saving = ref(false)

async function createCar(data: Partial<Car>) {
  saving.value = true
  try {
    await carStore.create(data)
    router.push('/cars')
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Add Car</h1>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-sm">
      <CarForm
        submit-text="Create"
        :loading="saving"
        @submit="createCar"
        @cancel="router.push('/cars')"
      />
    </div>
  </div>
</template>
