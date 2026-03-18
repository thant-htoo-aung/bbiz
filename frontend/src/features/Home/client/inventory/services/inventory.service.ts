import type { Item } from '../models/item'
import { ItemRepository } from '../repositories/item.repository'

const itemRepository = new ItemRepository()

export const inventoryService = {
  getAll(): Promise<Item[]> {
    return itemRepository.getAll()
  },
  getById(id: number): Promise<Item> {
    return itemRepository.getById(id)
  },
  create(data: Partial<Item>): Promise<Item> {
    return itemRepository.create(data)
  },
  update(id: number, data: Partial<Item>): Promise<Item> {
    return itemRepository.update(id, data)
  },
  delete(id: number): Promise<void> {
    return itemRepository.delete(id)
  },
}
