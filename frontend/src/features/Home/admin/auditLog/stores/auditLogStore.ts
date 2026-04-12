import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { AuditLog, AuditMeta } from '../models/auditLog'
import { auditLogService } from '../services/auditLog.service'

export const useAdminAuditLogStore = defineStore('admin-audit-logs', () => {
  const logs = ref<AuditLog[]>([])
  const log = ref<AuditLog | null>(null)
  const meta = ref<AuditMeta | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function fetchAll(params?: Record<string, any>) {
    loading.value = true
    error.value = null
    try {
      const res = await auditLogService.getAll(params)
      logs.value = res.data
      meta.value = res.meta
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load audit logs'
      throw e
    } finally {
      loading.value = false
    }
  }

  async function fetchById(id: number) {
    loading.value = true
    error.value = null
    try {
      const res = await auditLogService.getById(id)
      log.value = res.data
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load audit log'
      throw e
    } finally {
      loading.value = false
    }
  }

  return { logs, log, meta, loading, error, fetchAll, fetchById }
})

