import type { Gate } from '../models/gate'
import { GateRepository } from '../repositories/gate.repository'

const gateRepository = new GateRepository()

export const gateService = {
  getAll(): Promise<Gate[]> {
    return gateRepository.getAll()
  },
  getById(id: number): Promise<Gate> {
    return gateRepository.getById(id)
  },
  create(data: Partial<Gate>): Promise<Gate> {
    return gateRepository.create(data)
  },
  update(id: number, data: Partial<Gate>): Promise<Gate> {
    return gateRepository.update(id, data)
  },
  delete(id: number): Promise<void> {
    return gateRepository.delete(id)
  },
}
