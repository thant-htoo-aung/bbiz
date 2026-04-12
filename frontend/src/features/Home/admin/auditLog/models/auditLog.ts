export interface AuditActor {
  id: number
  name: string
  email: string
}

export interface AuditCompany {
  id: number
  name: string
}

export interface AuditLog {
  id: number
  action: string
  company_id: number | null
  actor_user_id: number | null
  auditable_type: string | null
  auditable_id: number | null
  old_values: Record<string, any> | null
  new_values: Record<string, any> | null
  ip: string | null
  user_agent: string | null
  created_at: string
  actor: AuditActor | null
  company: AuditCompany | null
}

export interface AuditMeta {
  current_page: number
  last_page: number
  per_page: number
  total: number
}

