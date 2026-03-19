<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import { useRoute, useRouter } from 'vue-router'
import { Icon } from '@iconify/vue'
import { useTrackingStore } from '../stores/trackingStore'
import TrackingForm from '../components/TrackingForm.vue'

const route = useRoute()
const router = useRouter()
const trackingStore = useTrackingStore()
const { tracking, loading } = storeToRefs(trackingStore)

const id = computed(() => Number(route.params.id))
const editing = ref(false)
const saving = ref(false)

async function load() {
  if (!Number.isFinite(id.value)) return
  await trackingStore.fetchById(id.value)
}

async function depart() {
  if (!tracking.value) return
  if (!tracking.value.departure_location) {
    alert('Please select departure gate first (edit the tracking).')
    return
  }
  saving.value = true
  try {
    await trackingStore.update(tracking.value.id, {
      status: 'departed',
      departure_at: new Date().toISOString(),
    })
    await trackingStore.fetchById(tracking.value.id)
  } finally {
    saving.value = false
  }
}

async function arrive() {
  if (!tracking.value) return
  if (!tracking.value.arrival_location) {
    alert('Please select arrival gate first (edit the tracking).')
    return
  }
  saving.value = true
  try {
    await trackingStore.update(tracking.value.id, {
      status: 'arrived',
      arrival_at: new Date().toISOString(),
      departure_at: tracking.value.departure_at,
    })
    await trackingStore.fetchById(tracking.value.id)
  } finally {
    saving.value = false
  }
}

async function save(payload: any) {
  if (!tracking.value) return
  saving.value = true
  try {
    await trackingStore.update(tracking.value.id, payload)
    await trackingStore.fetchById(tracking.value.id)
    editing.value = false
  } finally {
    saving.value = false
  }
}

async function remove() {
  if (!tracking.value) return
  if (!confirm('Are you sure?')) return
  await trackingStore.remove(tracking.value.id)
  router.push('/trackings')
}

onMounted(load)
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Tracking Detail</h1>
      <div class="flex items-center gap-2">
        <button
          type="button"
          class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50"
          @click="router.push('/trackings')"
        >
          Back
        </button>
        <button
          v-if="tracking && !editing"
          type="button"
          class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
          @click="editing = true"
        >
          <Icon icon="mdi:pencil" />
          Edit
        </button>
        <button
          v-if="tracking && !editing && tracking.status === 'planned'"
          type="button"
          class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
          @click="depart"
        >
          <Icon icon="mdi:truck-fast" />
          Departure
        </button>
        <button
          v-if="tracking && !editing && tracking.status === 'departed'"
          type="button"
          class="flex items-center gap-2 rounded-md bg-green-600 px-4 py-2 text-white hover:bg-green-700"
          @click="arrive"
        >
          <Icon icon="mdi:flag-checkered" />
          Arrival
        </button>
        <button
          v-if="tracking"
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

    <div v-else-if="tracking" class="space-y-6">
      <div v-if="editing" class="rounded-lg bg-white p-6 shadow-sm">
        <TrackingForm
          :value="tracking"
          submit-text="Save"
          :loading="saving"
          @submit="save"
          @cancel="editing = false"
        />
      </div>

      <div v-else class="rounded-lg bg-white p-6 shadow-sm space-y-4">
        <div>
          <div class="text-sm font-medium text-gray-500">Car</div>
          <div class="text-gray-900">
            {{ tracking.car?.plate_number ?? tracking.car_id ?? '-' }}
          </div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Driver</div>
          <div class="text-gray-900">{{ tracking.driver?.name ?? tracking.driver_id ?? '-' }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Departure</div>
          <div class="text-gray-900">
            {{ tracking.departure_at }} ({{ tracking.departure_location }})
          </div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Arrival</div>
          <div class="text-gray-900">
            {{ tracking.arrival_at ?? '-' }} ({{ tracking.arrival_location ?? '-' }})
          </div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Status</div>
          <div class="text-gray-900">{{ tracking.status }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Items</div>
          <div v-if="tracking.items.length === 0" class="text-gray-900">-</div>
          <div v-else class="space-y-1">
            <div v-for="it in tracking.items" :key="it.id" class="text-gray-900">
              {{ it.name }}: {{ it.quantity }} {{ it.unit }}
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="rounded-lg bg-white p-6 shadow-sm">Not found.</div>
  </div>
</template>
