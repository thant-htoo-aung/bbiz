import { httpClient } from '@/shared/http/http_client'
import type { ApiResponse } from '@/shared/interfaces/api_response'
import type { CompanyUser } from '../models/user'

export class UserRepository {
  async getAll(): Promise<CompanyUser[]> {
    const res = await httpClient.get<ApiResponse<CompanyUser[]>>('client/users')
    return res.data
  }

  async getById(id: number): Promise<CompanyUser> {
    const res = await httpClient.get<ApiResponse<CompanyUser>>(`client/users/${id}`)
    return res.data
  }

  async create(data: any): Promise<CompanyUser> {
    const res = await httpClient.post<ApiResponse<CompanyUser>>('client/users', data)
    return res.data
  }

  async update(id: number, data: any): Promise<CompanyUser> {
    const res = await httpClient.put<ApiResponse<CompanyUser>>(`client/users/${id}`, data)
    return res.data
  }

  async deactivate(id: number): Promise<void> {
    await httpClient.delete(`client/users/${id}`)
  }
}

