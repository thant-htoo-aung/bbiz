import type { CompanyUser } from '../models/user'
import { UserRepository } from '../repositories/user.repository'

const userRepository = new UserRepository()

export const userService = {
  getAll(): Promise<CompanyUser[]> {
    return userRepository.getAll()
  },
  getById(id: number): Promise<CompanyUser> {
    return userRepository.getById(id)
  },
  create(data: any): Promise<CompanyUser> {
    return userRepository.create(data)
  },
  update(id: number, data: any): Promise<CompanyUser> {
    return userRepository.update(id, data)
  },
  deactivate(id: number): Promise<void> {
    return userRepository.deactivate(id)
  },
}

