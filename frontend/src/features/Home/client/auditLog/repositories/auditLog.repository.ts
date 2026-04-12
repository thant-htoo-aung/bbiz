import { httpClient } from '@/shared/http/http_client'
import type { AuditLog, AuditMeta } from '../models/auditLog'

export interface AuditLogListResponse {
  data: AuditLog[]
  meta: AuditMeta | null
}

export class AuditLogRepository {
  async getAll(params?: Record<string, any>): Promise<AuditLogListResponse> {
    return httpClient.get<AuditLogListResponse>('client/audit-logs', { params })
  }

  async getById(id: number): Promise<{ data: AuditLog }> {
    return httpClient.get<{ data: AuditLog }>(`client/audit-logs/${id}`)
  }
}

