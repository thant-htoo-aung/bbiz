export interface ClientCompanyOwner {
  id: number
  name: string
  email: string
}

export interface ClientCompany {
  id: number
  name: string
  email: string | null
  phone: string | null
  address: string | null
  is_active: boolean
  owner_user_id: number | null
  owner: ClientCompanyOwner | null
  created_at?: string
  updated_at?: string
}

