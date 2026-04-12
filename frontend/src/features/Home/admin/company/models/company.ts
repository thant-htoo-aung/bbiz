export interface CompanyOwner {
  id: number
  name: string
  email: string
}

export interface Company {
  id: number
  name: string
  email: string | null
  phone: string | null
  address: string | null
  is_active: boolean
  owner_user_id: number | null
  owner: CompanyOwner | null
  created_at?: string
  updated_at?: string
}

