export interface AdminUserCompany {
  id: number
  name: string
}

export interface AdminUser {
  id: number
  name: string
  email: string
  role: 'System Admin' | 'System User'
  company_id: number | null
  company_role: 'owner' | 'admin' | 'staff' | null
  is_active: boolean
  company: AdminUserCompany | null
  created_at?: string
  updated_at?: string
}

