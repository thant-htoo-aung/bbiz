export interface Invoice {
  id: number
  invoice_number: string
  customer_id: number | null
  issue_date: string
  due_date: string | null
  status: 'draft' | 'sent' | 'paid' | 'cancelled'
  total: string | number
  notes: string | null
  created_at?: string
  updated_at?: string
}

