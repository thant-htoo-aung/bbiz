<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue'
import { storeToRefs } from 'pinia'
import { useCompanyStore } from '@/features/Home/admin/company/stores/companyStore'
import type { Company } from '@/features/Home/admin/company/models/company'
import type { AdminUser } from '../models/user'

const props = withDefaults(
  defineProps<{
    value?: Partial<AdminUser>
    submitText?: string
    loading?: boolean
    showCancel?: boolean
    passwordRequired?: boolean
  }>(),
  {
    value: () => ({}),
    submitText: 'Save',
    loading: false,
    showCancel: true,
    passwordRequired: true,
  },
)

const emit = defineEmits<{
  (e: 'submit', value: any): void
  (e: 'cancel'): void
}>()

const companyStore = useCompanyStore()
const { companies } = storeToRefs(companyStore)

const form = ref<any>({
  name: '',
  email: '',
  role: 'System User',
  company_id: null,
  is_active: true,
  password: '',
})

watch(
  () => props.value,
  (v) => {
    form.value = {
      name: '',
      email: '',
      role: 'System User',
      ...v,
      company_id: (v as any)?.company_id ?? (v as any)?.company?.id ?? null,
      is_active: (v as any)?.is_active ?? true,
      password: '',
    }
  },
  { immediate: true, deep: true },
)

const companyLabel = (c: Company) => c.name

watch(
  () => form.value.role,
  (role) => {
    if (role === 'System Admin') {
      form.value.company_id = null
    }
  },
)

const canSelectCompany = computed(() => form.value.role !== 'System Admin')

function submit() {
  const payload: any = {
    name: form.value.name,
    email: form.value.email,
    role: form.value.role,
    company_id: canSelectCompany.value
      ? form.value.company_id
        ? Number(form.value.company_id)
        : null
      : null,
    is_active: !!form.value.is_active,
  }

  if (
    props.passwordRequired ||
    (form.value.password && String(form.value.password).trim().length > 0)
  ) {
    payload.password = form.value.password
  }

  emit('submit', payload)
}

onMounted(async () => {
  if (companies.value.length === 0) await companyStore.fetchAll()
})
</script>

<template>
  <form @submit.prevent="submit" class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
      <label class="block text-sm font-medium text-gray-700">Name</label>
      <input v-model="form.name" required class="mt-1 block w-full" />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Email</label>
      <input v-model="form.email" required type="email" class="mt-1 block w-full" />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Role</label>
      <select v-model="form.role" class="mt-1 block w-full">
        <option value="System User">System User</option>
        <option value="System Admin">System Admin</option>
      </select>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Company</label>
      <select v-model="form.company_id" class="mt-1 block w-full" :disabled="!canSelectCompany">
        <option :value="null">No company</option>
        <option v-for="c in companies" :key="c.id" :value="c.id">
          {{ companyLabel(c) }}
        </option>
      </select>
    </div>

    <div class="md:col-span-2">
      <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
        <input v-model="form.is_active" type="checkbox" />
        Active
      </label>
    </div>

    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">Password</label>
      <input
        v-model="form.password"
        :required="passwordRequired"
        type="password"
        class="mt-1 block w-full"
        :placeholder="passwordRequired ? '' : 'Leave blank to keep current password'"
      />
    </div>

    <div class="md:col-span-2 flex justify-end gap-2">
      <button
        v-if="showCancel"
        type="button"
        @click="$emit('cancel')"
        class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50"
      >
        Cancel
      </button>
      <button
        type="submit"
        :disabled="loading"
        class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60"
      >
        {{ submitText }}
      </button>
    </div>
  </form>
</template>
