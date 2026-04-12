<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import { useRoute, useRouter } from 'vue-router'
import { Icon } from '@iconify/vue'
import CompanyForm from '../components/CompanyForm.vue'
import { useCompanyStore } from '../stores/companyStore'

const route = useRoute()
const router = useRouter()
const companyStore = useCompanyStore()
const { company, loading } = storeToRefs(companyStore)

const id = computed(() => Number(route.params.id))
const editing = ref(false)
const saving = ref(false)

async function load() {
  if (!Number.isFinite(id.value)) return
  await companyStore.fetchById(id.value)
}

async function save(payload: any) {
  if (!company.value) return
  saving.value = true
  try {
    await companyStore.update(company.value.id, payload)
    await companyStore.fetchById(company.value.id)
    editing.value = false
  } finally {
    saving.value = false
  }
}

async function remove() {
  if (!company.value) return
  if (!confirm('Are you sure?')) return
  await companyStore.remove(company.value.id)
  router.push('/admin/companies')
}

onMounted(load)
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Company Detail</h1>
      <div class="flex items-center gap-2">
        <button
          type="button"
          class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50"
          @click="router.push('/admin/companies')"
        >
          Back
        </button>
        <button
          v-if="company && !editing"
          type="button"
          class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
          @click="editing = true"
        >
          <Icon icon="mdi:pencil" />
          Edit
        </button>
        <button
          v-if="company"
          type="button"
          class="flex items-center gap-2 rounded-md bg-red-600 px-4 py-2 text-white hover:bg-red-700"
          @click="remove"
        >
          <Icon icon="mdi:delete" />
          Delete
        </button>
      </div>
    </div>

    <div v-if="loading" class="rounded-lg bg-white p-6 shadow-sm">Loading...</div>

    <div v-else-if="company" class="space-y-6">
      <div v-if="editing" class="rounded-lg bg-white p-6 shadow-sm">
        <CompanyForm
          :value="company"
          submit-text="Save"
          :loading="saving"
          :include-owner="false"
          @submit="save"
          @cancel="editing = false"
        />
      </div>

      <div v-else class="rounded-lg bg-white p-6 shadow-sm space-y-4">
        <div>
          <div class="text-sm font-medium text-gray-500">Name</div>
          <div class="text-lg font-semibold text-gray-900">{{ company.name }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Owner</div>
          <div class="text-gray-900">{{ company.owner?.email ?? '-' }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Active</div>
          <div class="text-gray-900">{{ company.is_active ? 'Yes' : 'No' }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Email</div>
          <div class="text-gray-900">{{ company.email ?? '-' }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Phone</div>
          <div class="text-gray-900">{{ company.phone ?? '-' }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Address</div>
          <div class="text-gray-900 whitespace-pre-wrap">{{ company.address ?? '-' }}</div>
        </div>
      </div>
    </div>

    <div v-else class="rounded-lg bg-white p-6 shadow-sm">Not found.</div>
  </div>
</template>

