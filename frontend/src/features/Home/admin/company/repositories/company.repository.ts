import { httpClient } from '@/shared/http/http_client'
import type { ApiResponse } from '@/shared/interfaces/api_response'
import type { Company } from '../models/company'

export class CompanyRepository {
  async getAll(): Promise<Company[]> {
    const res = await httpClient.get<ApiResponse<Company[]>>('admin/companies')
    return res.data
  }

  async getById(id: number): Promise<Company> {
    const res = await httpClient.get<ApiResponse<Company>>(`admin/companies/${id}`)
    return res.data
  }

  async create(data: any): Promise<Company> {
    const res = await httpClient.post<ApiResponse<Company>>('admin/companies', data)
    return res.data
  }

  async update(id: number, data: any): Promise<Company> {
    const res = await httpClient.put<ApiResponse<Company>>(`admin/companies/${id}`, data)
    return res.data
  }

  async delete(id: number): Promise<void> {
    await httpClient.delete(`admin/companies/${id}`)
  }
}

