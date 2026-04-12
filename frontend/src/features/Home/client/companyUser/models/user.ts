export interface CompanyUserCompany {
  id: number
  name: string
}

export interface CompanyUser {
  id: number
  name: string
  email: string
  role: string
  company_id: number | null
  company_role: 'owner' | 'admin' | 'staff' | null
  permissions?: string[]
  is_active: boolean
  company: CompanyUserCompany | null
  created_at?: string
  updated_at?: string
}
