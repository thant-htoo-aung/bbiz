<script setup lang="ts">
import { onMounted } from 'vue'
import { storeToRefs } from 'pinia'
import { Icon } from '@iconify/vue'
import { useAdminAuditLogStore } from '../stores/auditLogStore'

const auditLogStore = useAdminAuditLogStore()
const { logs, loading } = storeToRefs(auditLogStore)

function formatDate(value: string) {
  const d = new Date(value)
  if (Number.isNaN(d.getTime())) return value
  return d.toLocaleString()
}

onMounted(() => auditLogStore.fetchAll({ per_page: 50 }))
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Audit Logs</h1>
    </div>

    <div class="rounded-lg bg-white shadow-sm overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Date
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Action
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Company
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Actor
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Auditable
            </th>
            <th
              class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Actions
            </th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-if="loading">
            <td class="px-6 py-4" colspan="6">Loading...</td>
          </tr>
          <tr v-for="l in logs" :key="l.id">
            <td class="px-6 py-4 whitespace-nowrap">{{ formatDate(l.created_at) }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ l.action }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ l.company?.name ?? '-' }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ l.actor?.email ?? '-' }}</td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span v-if="l.auditable_type"
                >{{ l.auditable_type }} #{{ l.auditable_id ?? '-' }}</span
              >
              <span v-else>-</span>
            </td>
            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
              <router-link
                :to="`/admin/audit-logs/${l.id}`"
                class="text-blue-600 hover:text-blue-900 inline-flex"
              >
                <Icon icon="mdi:eye" />
              </router-link>
            </td>
          </tr>
          <tr v-if="!loading && logs.length === 0">
            <td class="px-6 py-4" colspan="6">No audit logs found.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
