import { httpClient } from '@/shared/http/http_client'
import type { ApiResponse } from '@/shared/interfaces/api_response'
import type { Item } from '../models/item'

export class ItemRepository {
  async getAll(): Promise<Item[]> {
    const res = await httpClient.get<ApiResponse<Item[]>>('client/items')
    return res.data
  }

  async getById(id: number): Promise<Item> {
    const res = await httpClient.get<ApiResponse<Item>>(`client/items/${id}`)
    return res.data
  }

  async create(data: Partial<Item>): Promise<Item> {
    const res = await httpClient.post<ApiResponse<Item>>('client/items', data)
    return res.data
  }

  async update(id: number, data: Partial<Item>): Promise<Item> {
    const res = await httpClient.put<ApiResponse<Item>>(`client/items/${id}`, data)
    return res.data
  }

  async delete(id: number): Promise<void> {
    await httpClient.delete(`client/items/${id}`)
  }
}
