import { httpClient } from '@/shared/http/http_client'
import type { ApiResponse } from '@/shared/interfaces/api_response'
import type { Customer } from '../models/customer'

export class CustomerRepository {
  async getAll(): Promise<Customer[]> {
    const res = await httpClient.get<ApiResponse<Customer[]>>('client/customers')
    return res.data
  }

  async getById(id: number): Promise<Customer> {
    const res = await httpClient.get<ApiResponse<Customer>>(`client/customers/${id}`)
    return res.data
  }

  async create(data: Partial<Customer>): Promise<Customer> {
    const res = await httpClient.post<ApiResponse<Customer>>('client/customers', data)
    return res.data
  }

  async update(id: number, data: Partial<Customer>): Promise<Customer> {
    const res = await httpClient.put<ApiResponse<Customer>>(`client/customers/${id}`, data)
    return res.data
  }

  async delete(id: number): Promise<void> {
    await httpClient.delete(`client/customers/${id}`)
  }
}
