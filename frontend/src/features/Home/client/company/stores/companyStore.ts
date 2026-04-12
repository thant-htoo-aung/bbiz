import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { ClientCompany } from '../models/company'
import { companyService } from '../services/company.service'

export const useClientCompanyStore = defineStore('client-company', () => {
  const company = ref<ClientCompany | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)

  async function fetch() {
    loading.value = true
    error.value = null
    try {
      company.value = await companyService.get()
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to load company'
      throw e
    } finally {
      loading.value = false
    }
  }

  async function update(data: Partial<ClientCompany>) {
    loading.value = true
    error.value = null
    try {
      company.value = await companyService.update(data)
    } catch (e: any) {
      error.value = e?.message ?? 'Failed to update company'
      throw e
    } finally {
      loading.value = false
    }
  }

  return { company, loading, error, fetch, update }
})

