import type { AdminUser } from '../models/user'
import { UserRepository } from '../repositories/user.repository'

const userRepository = new UserRepository()

export const userService = {
  getAll(): Promise<AdminUser[]> {
    return userRepository.getAll()
  },
  getById(id: number): Promise<AdminUser> {
    return userRepository.getById(id)
  },
  create(data: any): Promise<AdminUser> {
    return userRepository.create(data)
  },
  update(id: number, data: any): Promise<AdminUser> {
    return userRepository.update(id, data)
  },
  delete(id: number): Promise<void> {
    return userRepository.delete(id)
  },
}

