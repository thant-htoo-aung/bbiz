import { httpClient } from '@/shared/http/http_client'
import type { ApiResponse } from '@/shared/interfaces/api_response'
import type { Gate } from '../models/gate'

export class GateRepository {
  async getAll(): Promise<Gate[]> {
    const res = await httpClient.get<ApiResponse<Gate[]>>('client/gates')
    return res.data
  }

  async getById(id: number): Promise<Gate> {
    const res = await httpClient.get<ApiResponse<Gate>>(`client/gates/${id}`)
    return res.data
  }

  async create(data: Partial<Gate>): Promise<Gate> {
    const res = await httpClient.post<ApiResponse<Gate>>('client/gates', data)
    return res.data
  }

  async update(id: number, data: Partial<Gate>): Promise<Gate> {
    const res = await httpClient.put<ApiResponse<Gate>>(`client/gates/${id}`, data)
    return res.data
  }

  async delete(id: number): Promise<void> {
    await httpClient.delete(`client/gates/${id}`)
  }
}
