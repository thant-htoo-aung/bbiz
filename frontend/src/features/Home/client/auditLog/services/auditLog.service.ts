import { AuditLogRepository } from '../repositories/auditLog.repository'

const auditLogRepository = new AuditLogRepository()

export const auditLogService = {
  getAll(params?: Record<string, any>) {
    return auditLogRepository.getAll(params)
  },
  getById(id: number) {
    return auditLogRepository.getById(id)
  },
}

