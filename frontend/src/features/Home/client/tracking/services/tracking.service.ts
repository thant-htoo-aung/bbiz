import type { Tracking } from '../models/tracking'
import { TrackingRepository } from '../repositories/tracking.repository'

const trackingRepository = new TrackingRepository()

export const trackingService = {
  getAll(): Promise<Tracking[]> {
    return trackingRepository.getAll()
  },
  getById(id: number): Promise<Tracking> {
    return trackingRepository.getById(id)
  },
  create(data: Partial<Tracking>): Promise<Tracking> {
    return trackingRepository.create(data)
  },
  update(id: number, data: Partial<Tracking>): Promise<Tracking> {
    return trackingRepository.update(id, data)
  },
  delete(id: number): Promise<void> {
    return trackingRepository.delete(id)
  },
}
