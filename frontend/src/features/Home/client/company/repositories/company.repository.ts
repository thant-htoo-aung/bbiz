import { httpClient } from '@/shared/http/http_client'
import type { ApiResponse } from '@/shared/interfaces/api_response'
import type { ClientCompany } from '../models/company'

export class CompanyRepository {
  async get(): Promise<ClientCompany> {
    const res = await httpClient.get<ApiResponse<ClientCompany>>('client/company')
    return res.data
  }

  async update(data: Partial<ClientCompany>): Promise<ClientCompany> {
    const res = await httpClient.put<ApiResponse<ClientCompany>>('client/company', data)
    return res.data
  }
}

