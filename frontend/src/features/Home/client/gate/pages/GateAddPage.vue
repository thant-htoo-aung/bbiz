<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useGateStore } from '../stores/gateStore'
import GateForm from '../components/GateForm.vue'
import type { Gate } from '../models/gate'

const router = useRouter()
const gateStore = useGateStore()

const saving = ref(false)

async function createGate(data: Partial<Gate>) {
  saving.value = true
  try {
    await gateStore.create(data)
    router.push('/gates')
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Add Gate</h1>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-sm">
      <GateForm
        submit-text="Create"
        :loading="saving"
        @submit="createGate"
        @cancel="router.push('/gates')"
      />
    </div>
  </div>
</template>

