export interface Driver {
  id: number
  name: string
  phone: string | null
  license_number: string
  status: string
  created_at?: string
  updated_at?: string
}

