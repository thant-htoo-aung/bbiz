import type { ClientCompany } from '../models/company'
import { CompanyRepository } from '../repositories/company.repository'

const companyRepository = new CompanyRepository()

export const companyService = {
  get(): Promise<ClientCompany> {
    return companyRepository.get()
  },
  update(data: Partial<ClientCompany>): Promise<ClientCompany> {
    return companyRepository.update(data)
  },
}

