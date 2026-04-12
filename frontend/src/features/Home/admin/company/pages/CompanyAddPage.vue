<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import CompanyForm from '../components/CompanyForm.vue'
import { useCompanyStore } from '../stores/companyStore'

const router = useRouter()
const companyStore = useCompanyStore()
const saving = ref(false)

async function createCompany(payload: any) {
  saving.value = true
  try {
    await companyStore.create(payload)
    router.push('/admin/companies')
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Add Company</h1>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-sm">
      <CompanyForm
        submit-text="Create"
        :loading="saving"
        :include-owner="true"
        @submit="createCompany"
        @cancel="router.push('/admin/companies')"
      />
    </div>
  </div>
</template>

