import type { Car } from '../models/car'
import { CarRepository } from '../repositories/car.repository'

const carRepository = new CarRepository()

export const carService = {
  getAll(): Promise<Car[]> {
    return carRepository.getAll()
  },
  getById(id: number): Promise<Car> {
    return carRepository.getById(id)
  },
  create(data: Partial<Car>): Promise<Car> {
    return carRepository.create(data)
  },
  update(id: number, data: Partial<Car>): Promise<Car> {
    return carRepository.update(id, data)
  },
  delete(id: number): Promise<void> {
    return carRepository.delete(id)
  },
}
