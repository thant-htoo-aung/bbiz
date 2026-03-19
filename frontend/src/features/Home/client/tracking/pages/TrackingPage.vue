<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import { Icon } from '@iconify/vue'
import { useTrackingStore } from '../stores/trackingStore'

const trackingStore = useTrackingStore()
const { trackings, loading } = storeToRefs(trackingStore)

type TrackingTab = 'planned' | 'departed' | 'arrived'
const activeTab = ref<TrackingTab>('planned')

const planned = computed(() => trackings.value.filter((t) => t.status === 'planned'))
const departed = computed(() => trackings.value.filter((t) => t.status === 'departed'))
const arrived = computed(() => trackings.value.filter((t) => t.status === 'arrived'))

const currentList = computed(() => {
  if (activeTab.value === 'planned') return planned.value
  if (activeTab.value === 'departed') return departed.value
  return arrived.value
})

async function deleteTracking(id: number) {
  if (confirm('Are you sure?')) {
    await trackingStore.remove(id)
  }
}

async function markDeparted(id: number) {
  const now = new Date().toISOString()
  await trackingStore.update(id, { status: 'departed', departure_at: now })
}

async function markArrived(id: number) {
  const t = trackings.value.find((x) => x.id === id)
  if (!t?.arrival_location) {
    alert('Please select arrival gate first (edit the tracking).')
    return
  }
  const now = new Date().toISOString()
  await trackingStore.update(id, {
    status: 'arrived',
    arrival_at: now,
    departure_at: t.departure_at,
  })
}

onMounted(() => trackingStore.fetchAll())
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Tracking</h1>
      <router-link
        to="/trackings/add"
        class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
      >
        <Icon icon="mdi:plus" />
        Add Tracking
      </router-link>
    </div>

    <div v-if="loading" class="rounded-lg bg-white p-6 shadow-sm">Loading...</div>

    <div v-else class="space-y-4">
      <div class="inline-flex rounded-md bg-gray-100 p-1">
        <button
          type="button"
          class="rounded-md px-4 py-2 text-sm font-medium"
          :class="
            activeTab === 'planned'
              ? 'bg-white shadow-sm text-gray-900'
              : 'text-gray-600 hover:text-gray-900'
          "
          @click="activeTab = 'planned'"
        >
          Planned ({{ planned.length }})
        </button>
        <button
          type="button"
          class="rounded-md px-4 py-2 text-sm font-medium"
          :class="
            activeTab === 'departed'
              ? 'bg-white shadow-sm text-gray-900'
              : 'text-gray-600 hover:text-gray-900'
          "
          @click="activeTab = 'departed'"
        >
          Departed ({{ departed.length }})
        </button>
        <button
          type="button"
          class="rounded-md px-4 py-2 text-sm font-medium"
          :class="
            activeTab === 'arrived'
              ? 'bg-white shadow-sm text-gray-900'
              : 'text-gray-600 hover:text-gray-900'
          "
          @click="activeTab = 'arrived'"
        >
          Arrived ({{ arrived.length }})
        </button>
      </div>

      <div class="rounded-lg bg-white shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Car
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Driver
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Departure
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Arrival
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Status
              </th>
              <th
                class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Actions
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="t in currentList" :key="t.id">
              <td class="px-6 py-4 whitespace-nowrap">
                {{ t.car?.plate_number ?? t.car_id ?? '-' }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                {{ t.driver?.name ?? t.driver_id ?? '-' }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                {{ t.departure_at }} {{ t.departure_location ?? '-' }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                {{ t.arrival_at }} {{ t.arrival_location ?? '-' }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap">{{ t.status }}</td>
              <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                <router-link
                  :to="`/trackings/${t.id}`"
                  class="text-blue-600 hover:text-blue-900 inline-flex"
                >
                  <Icon icon="mdi:eye" />
                </router-link>
                <button
                  v-if="activeTab === 'planned'"
                  @click="markDeparted(t.id)"
                  class="rounded-md bg-blue-600 px-3 py-1.5 text-white hover:bg-blue-700"
                >
                  Departure
                </button>
                <button
                  v-else-if="activeTab === 'departed'"
                  @click="markArrived(t.id)"
                  class="rounded-md bg-green-600 px-3 py-1.5 text-white hover:bg-green-700"
                >
                  Arrival
                </button>
                <button
                  v-else
                  @click="deleteTracking(t.id)"
                  class="text-red-600 hover:text-red-900"
                >
                  <Icon icon="mdi:delete" />
                </button>
              </td>
            </tr>
            <tr v-if="currentList.length === 0">
              <td class="px-6 py-4" colspan="6">No records.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>
