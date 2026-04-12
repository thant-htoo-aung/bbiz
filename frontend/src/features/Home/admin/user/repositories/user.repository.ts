import { httpClient } from '@/shared/http/http_client'
import type { ApiResponse } from '@/shared/interfaces/api_response'
import type { AdminUser } from '../models/user'

export class UserRepository {
  async getAll(): Promise<AdminUser[]> {
    const res = await httpClient.get<ApiResponse<AdminUser[]>>('admin/users')
    return res.data
  }

  async getById(id: number): Promise<AdminUser> {
    const res = await httpClient.get<ApiResponse<AdminUser>>(`admin/users/${id}`)
    return res.data
  }

  async create(data: any): Promise<AdminUser> {
    const res = await httpClient.post<ApiResponse<AdminUser>>('admin/users', data)
    return res.data
  }

  async update(id: number, data: any): Promise<AdminUser> {
    const res = await httpClient.put<ApiResponse<AdminUser>>(`admin/users/${id}`, data)
    return res.data
  }

  async delete(id: number): Promise<void> {
    await httpClient.delete(`admin/users/${id}`)
  }
}

