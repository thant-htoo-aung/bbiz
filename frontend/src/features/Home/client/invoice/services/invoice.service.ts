import type { Invoice } from '../models/invoice'
import { InvoiceRepository } from '../repositories/invoice.repository'

const invoiceRepository = new InvoiceRepository()

export const invoiceService = {
  getAll(): Promise<Invoice[]> {
    return invoiceRepository.getAll()
  },
  getById(id: number): Promise<Invoice> {
    return invoiceRepository.getById(id)
  },
  create(data: Partial<Invoice>): Promise<Invoice> {
    return invoiceRepository.create(data)
  },
  update(id: number, data: Partial<Invoice>): Promise<Invoice> {
    return invoiceRepository.update(id, data)
  },
  delete(id: number): Promise<void> {
    return invoiceRepository.delete(id)
  },
}

