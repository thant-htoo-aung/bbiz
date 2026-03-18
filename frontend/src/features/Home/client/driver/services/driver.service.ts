import type { Driver } from '../models/driver'
import { DriverRepository } from '../repositories/driver.repository'

const driverRepository = new DriverRepository()

export const driverService = {
  getAll(): Promise<Driver[]> {
    return driverRepository.getAll()
  },
  getById(id: number): Promise<Driver> {
    return driverRepository.getById(id)
  },
  create(data: Partial<Driver>): Promise<Driver> {
    return driverRepository.create(data)
  },
  update(id: number, data: Partial<Driver>): Promise<Driver> {
    return driverRepository.update(id, data)
  },
  delete(id: number): Promise<void> {
    return driverRepository.delete(id)
  },
}
