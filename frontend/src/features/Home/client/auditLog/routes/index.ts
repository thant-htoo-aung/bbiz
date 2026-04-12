export const AUDIT_LOG_ROUTE = {
  path: 'audit-logs',
  name: 'audit-logs',
  component: () => import('../pages/AuditLogPage.vue'),
  meta: { requiresAuth: true, title: 'Audit History', permission: 'audit_logs' },
}

export const AUDIT_LOG_DETAIL_ROUTE = {
  path: 'audit-logs/:id',
  name: 'audit-logs-detail',
  component: () => import('../pages/AuditLogDetailPage.vue'),
  meta: { requiresAuth: true, title: 'Audit Log', permission: 'audit_logs' },
}

export default [AUDIT_LOG_ROUTE, AUDIT_LOG_DETAIL_ROUTE]
