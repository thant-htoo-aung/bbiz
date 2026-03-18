export interface Item {
  id: number
  name: string
  description: string | null
  quantity: number
  unit: string
  created_at?: string
  updated_at?: string
}

