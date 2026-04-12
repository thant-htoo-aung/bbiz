import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { Company } from '../models/company'
import { companyService } from '../services/company.service'

export const useCompanyStore = defineStore('admin-companies', () => {
  const companies = ref<Company[]>([])
  const company = ref<Company | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function fetchAll() {
    loading.value = true
    error.value = null
    try {
      companies.value = await companyService.getAll()
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load companies'
      throw e
    } finally {
      loading.value = false
    }
  }

  async function fetchById(id: number) {
    loading.value = true
    error.value = null
    try {
      company.value = await companyService.getById(id)
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load company'
      throw e
    } finally {
      loading.value = false
    }
  }

  async function create(data: any) {
    await companyService.create(data)
    await fetchAll()
  }

  async function update(id: number, data: any) {
    await companyService.update(id, data)
    await fetchAll()
  }

  async function remove(id: number) {
    await companyService.delete(id)
    await fetchAll()
  }

  return { companies, company, loading, error, fetchAll, fetchById, create, update, remove }
})

