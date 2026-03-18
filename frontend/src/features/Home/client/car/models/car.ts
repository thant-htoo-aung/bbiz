export interface Car {
  id: number
  plate_number: string
  model: string
  type: string | null
  color: string | null
  status: string
  created_at?: string
  updated_at?: string
}

