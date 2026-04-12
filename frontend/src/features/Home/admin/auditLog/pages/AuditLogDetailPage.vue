<script setup lang="ts">
import { onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { storeToRefs } from 'pinia'
import { useAdminAuditLogStore } from '../stores/auditLogStore'

const route = useRoute()
const router = useRouter()

const auditLogStore = useAdminAuditLogStore()
const { log, loading } = storeToRefs(auditLogStore)

const id = computed(() => Number(route.params.id))

function formatDate(value: string) {
  const d = new Date(value)
  if (Number.isNaN(d.getTime())) return value
  return d.toLocaleString()
}

onMounted(async () => {
  if (!id.value) return router.push('/admin/audit-logs')
  await auditLogStore.fetchById(id.value)
})
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Audit Log</h1>
      <router-link to="/admin/audit-logs" class="text-blue-600 hover:text-blue-900"
        >Back</router-link
      >
    </div>

    <div v-if="loading" class="rounded-lg bg-white p-6 shadow-sm">Loading...</div>

    <div v-else-if="log" class="rounded-lg bg-white p-6 shadow-sm space-y-4">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div><span class="font-semibold">Date:</span> {{ formatDate(log.created_at) }}</div>
        <div><span class="font-semibold">Action:</span> {{ log.action }}</div>
        <div><span class="font-semibold">Company:</span> {{ log.company?.name ?? '-' }}</div>
        <div><span class="font-semibold">Actor:</span> {{ log.actor?.email ?? '-' }}</div>
        <div>
          <span class="font-semibold">Auditable:</span>
          <span v-if="log.auditable_type"
            >{{ log.auditable_type }} #{{ log.auditable_id ?? '-' }}</span
          >
          <span v-else>-</span>
        </div>
        <div><span class="font-semibold">IP:</span> {{ log.ip ?? '-' }}</div>
      </div>

      <div>
        <h2 class="font-semibold mb-2">Old Values</h2>
        <pre class="rounded-md bg-gray-50 p-4 overflow-auto text-sm">{{
          log.old_values ? JSON.stringify(log.old_values, null, 2) : '-'
        }}</pre>
      </div>

      <div>
        <h2 class="font-semibold mb-2">New Values</h2>
        <pre class="rounded-md bg-gray-50 p-4 overflow-auto text-sm">{{
          log.new_values ? JSON.stringify(log.new_values, null, 2) : '-'
        }}</pre>
      </div>
    </div>

    <div v-else class="rounded-lg bg-white p-6 shadow-sm">Not found.</div>
  </div>
</template>
