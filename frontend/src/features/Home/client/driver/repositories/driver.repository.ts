import { httpClient } from '@/shared/http/http_client'
import type { ApiResponse } from '@/shared/interfaces/api_response'
import type { Driver } from '../models/driver'

export class DriverRepository {
  async getAll(): Promise<Driver[]> {
    const res = await httpClient.get<ApiResponse<Driver[]>>('client/drivers')
    return res.data
  }

  async getById(id: number): Promise<Driver> {
    const res = await httpClient.get<ApiResponse<Driver>>(`client/drivers/${id}`)
    return res.data
  }

  async create(data: Partial<Driver>): Promise<Driver> {
    const res = await httpClient.post<ApiResponse<Driver>>('client/drivers', data)
    return res.data
  }

  async update(id: number, data: Partial<Driver>): Promise<Driver> {
    const res = await httpClient.put<ApiResponse<Driver>>(`client/drivers/${id}`, data)
    return res.data
  }

  async delete(id: number): Promise<void> {
    await httpClient.delete(`client/drivers/${id}`)
  }
}
