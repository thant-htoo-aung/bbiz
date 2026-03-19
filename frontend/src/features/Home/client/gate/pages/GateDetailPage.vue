<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import { useRoute, useRouter } from 'vue-router'
import { Icon } from '@iconify/vue'
import { useGateStore } from '../stores/gateStore'
import GateForm from '../components/GateForm.vue'
import type { Gate } from '../models/gate'

const route = useRoute()
const router = useRouter()
const gateStore = useGateStore()
const { gate, loading } = storeToRefs(gateStore)

const id = computed(() => Number(route.params.id))
const editing = ref(false)
const saving = ref(false)

async function load() {
  if (!Number.isFinite(id.value)) return
  await gateStore.fetchById(id.value)
}

async function save(data: Partial<Gate>) {
  if (!gate.value) return
  saving.value = true
  try {
    await gateStore.update(gate.value.id, data)
    await gateStore.fetchById(gate.value.id)
    editing.value = false
  } finally {
    saving.value = false
  }
}

async function remove() {
  if (!gate.value) return
  if (!confirm('Are you sure?')) return
  await gateStore.remove(gate.value.id)
  router.push('/gates')
}

onMounted(load)
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Gate Detail</h1>
      <div class="flex items-center gap-2">
        <button
          type="button"
          class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50"
          @click="router.push('/gates')"
        >
          Back
        </button>
        <button
          v-if="gate && !editing"
          type="button"
          class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
          @click="editing = true"
        >
          <Icon icon="mdi:pencil" />
          Edit
        </button>
        <button
          v-if="gate"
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

    <div v-else-if="gate" class="space-y-6">
      <div v-if="editing" class="rounded-lg bg-white p-6 shadow-sm">
        <GateForm
          :value="gate"
          submit-text="Save"
          :loading="saving"
          @submit="save"
          @cancel="editing = false"
        />
      </div>

      <div v-else class="rounded-lg bg-white p-6 shadow-sm space-y-4">
        <div>
          <div class="text-sm font-medium text-gray-500">Name</div>
          <div class="text-lg font-semibold text-gray-900">{{ gate.name }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Location</div>
          <div class="text-gray-900">{{ gate.location ?? '-' }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Status</div>
          <div class="text-gray-900">{{ gate.status }}</div>
        </div>
      </div>
    </div>

    <div v-else class="rounded-lg bg-white p-6 shadow-sm">Not found.</div>
  </div>
</template>

