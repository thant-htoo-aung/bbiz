<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useTrackingStore } from '../stores/trackingStore'
import TrackingForm from '../components/TrackingForm.vue'

const router = useRouter()
const trackingStore = useTrackingStore()

const saving = ref(false)

async function createTracking(payload: any) {
  saving.value = true
  try {
    await trackingStore.create({ ...payload, status: 'planned' })
    router.push('/trackings')
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Add Tracking</h1>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-sm">
      <TrackingForm
        submit-text="Create"
        :loading="saving"
        @submit="createTracking"
        @cancel="router.push('/trackings')"
      />
    </div>
  </div>
</template>
