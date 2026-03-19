import { httpClient } from '@/shared/http/http_client'
import type { ApiResponse } from '@/shared/interfaces/api_response'
import type { Invoice } from '../models/invoice'

export class InvoiceRepository {
  async getAll(): Promise<Invoice[]> {
    const res = await httpClient.get<ApiResponse<Invoice[]>>('client/invoices')
    return res.data
  }

  async getById(id: number): Promise<Invoice> {
    const res = await httpClient.get<ApiResponse<Invoice>>(`client/invoices/${id}`)
    return res.data
  }

  async create(data: Partial<Invoice>): Promise<Invoice> {
    const res = await httpClient.post<ApiResponse<Invoice>>('client/invoices', data)
    return res.data
  }

  async update(id: number, data: Partial<Invoice>): Promise<Invoice> {
    const res = await httpClient.put<ApiResponse<Invoice>>(`client/invoices/${id}`, data)
    return res.data
  }

  async delete(id: number): Promise<void> {
    await httpClient.delete(`client/invoices/${id}`)
  }
}

