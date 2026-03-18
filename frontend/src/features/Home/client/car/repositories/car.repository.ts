import { httpClient } from '@/shared/http/http_client'
import type { ApiResponse } from '@/shared/interfaces/api_response'
import type { Car } from '../models/car'

export class CarRepository {
  async getAll(): Promise<Car[]> {
    const res = await httpClient.get<ApiResponse<Car[]>>('client/cars')
    return res.data
  }

  async getById(id: number): Promise<Car> {
    const res = await httpClient.get<ApiResponse<Car>>(`client/cars/${id}`)
    return res.data
  }

  async create(data: Partial<Car>): Promise<Car> {
    const res = await httpClient.post<ApiResponse<Car>>('client/cars', data)
    return res.data
  }

  async update(id: number, data: Partial<Car>): Promise<Car> {
    const res = await httpClient.put<ApiResponse<Car>>(`client/cars/${id}`, data)
    return res.data
  }

  async delete(id: number): Promise<void> {
    await httpClient.delete(`client/cars/${id}`)
  }
}
