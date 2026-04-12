import type { Company } from '../models/company'
import { CompanyRepository } from '../repositories/company.repository'

const companyRepository = new CompanyRepository()

export const companyService = {
  getAll(): Promise<Company[]> {
    return companyRepository.getAll()
  },
  getById(id: number): Promise<Company> {
    return companyRepository.getById(id)
  },
  create(data: any): Promise<Company> {
    return companyRepository.create(data)
  },
  update(id: number, data: any): Promise<Company> {
    return companyRepository.update(id, data)
  },
  delete(id: number): Promise<void> {
    return companyRepository.delete(id)
  },
}

