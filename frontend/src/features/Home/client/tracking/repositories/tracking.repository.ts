import { httpClient } from '@/shared/http/http_client'
import type { ApiResponse } from '@/shared/interfaces/api_response'
import type { Tracking } from '../models/tracking'

export class TrackingRepository {
  async getAll(): Promise<Tracking[]> {
    const res = await httpClient.get<ApiResponse<Tracking[]>>('client/trackings')
    return res.data
  }

  async getById(id: number): Promise<Tracking> {
    const res = await httpClient.get<ApiResponse<Tracking>>(`client/trackings/${id}`)
    return res.data
  }

  async create(data: Partial<Tracking>): Promise<Tracking> {
    const res = await httpClient.post<ApiResponse<Tracking>>('client/trackings', data)
    return res.data
  }

  async update(id: number, data: Partial<Tracking>): Promise<Tracking> {
    const res = await httpClient.put<ApiResponse<Tracking>>(`client/trackings/${id}`, data)
    return res.data
  }

  async delete(id: number): Promise<void> {
    await httpClient.delete(`client/trackings/${id}`)
  }
}
