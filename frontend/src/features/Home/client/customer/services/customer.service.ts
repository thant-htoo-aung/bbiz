import type { Customer } from '../models/customer'
import { CustomerRepository } from '../repositories/customer.repository'

const customerRepository = new CustomerRepository()

export const customerService = {
  getAll(): Promise<Customer[]> {
    return customerRepository.getAll()
  },
  getById(id: number): Promise<Customer> {
    return customerRepository.getById(id)
  },
  create(data: Partial<Customer>): Promise<Customer> {
    return customerRepository.create(data)
  },
  update(id: number, data: Partial<Customer>): Promise<Customer> {
    return customerRepository.update(id, data)
  },
  delete(id: number): Promise<void> {
    return customerRepository.delete(id)
  },
}
