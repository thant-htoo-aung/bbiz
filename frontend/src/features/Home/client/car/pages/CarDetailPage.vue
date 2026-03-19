<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import { useRoute, useRouter } from 'vue-router'
import { Icon } from '@iconify/vue'
import { useCarStore } from '../stores/carStore'
import CarForm from '../components/CarForm.vue'
import type { Car } from '../models/car'

const route = useRoute()
const router = useRouter()
const carStore = useCarStore()
const { car, loading } = storeToRefs(carStore)

const id = computed(() => Number(route.params.id))
const editing = ref(false)
const saving = ref(false)

async function load() {
  if (!Number.isFinite(id.value)) return
  await carStore.fetchById(id.value)
}

async function save(data: Partial<Car>) {
  if (!car.value) return
  saving.value = true
  try {
    await carStore.update(car.value.id, data)
    await carStore.fetchById(car.value.id)
    editing.value = false
  } finally {
    saving.value = false
  }
}

async function remove() {
  if (!car.value) return
  if (!confirm('Are you sure?')) return
  await carStore.remove(car.value.id)
  router.push('/cars')
}

onMounted(load)
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Car Detail</h1>
      <div class="flex items-center gap-2">
        <button
          type="button"
          class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50"
          @click="router.push('/cars')"
        >
          Back
        </button>
        <button
          v-if="car && !editing"
          type="button"
          class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
          @click="editing = true"
        >
          <Icon icon="mdi:pencil" />
          Edit
        </button>
        <button
          v-if="car"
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

    <div v-else-if="car" class="space-y-6">
      <div v-if="editing" class="rounded-lg bg-white p-6 shadow-sm">
        <CarForm
          :value="car"
          submit-text="Save"
          :loading="saving"
          @submit="save"
          @cancel="editing = false"
        />
      </div>

      <div v-else class="rounded-lg bg-white p-6 shadow-sm space-y-4">
        <div>
          <div class="text-sm font-medium text-gray-500">Plate</div>
          <div class="text-lg font-semibold text-gray-900">{{ car.plate_number }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Model</div>
          <div class="text-gray-900">{{ car.model }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Type</div>
          <div class="text-gray-900">{{ car.type ?? '-' }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Color</div>
          <div class="text-gray-900">{{ car.color ?? '-' }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Status</div>
          <div class="text-gray-900">{{ car.status }}</div>
        </div>
      </div>
    </div>

    <div v-else class="rounded-lg bg-white p-6 shadow-sm">Not found.</div>
  </div>
</template>

