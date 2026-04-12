<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import type { CompanyUser } from '../models/user'
import {
  COMPANY_MODULES,
  defaultModulesForCompanyRole,
} from '@/features/Home/client/permissions/modules'

const props = withDefaults(
  defineProps<{
    value?: Partial<CompanyUser>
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

const form = ref<any>({
  name: '',
  email: '',
  company_role: 'staff',
  is_active: true,
  password: '',
  permissions: [],
})

watch(
  () => props.value,
  (v) => {
    const role = ((v as any)?.company_role ?? 'staff') as 'owner' | 'admin' | 'staff'
    const permissions = Array.isArray((v as any)?.permissions)
      ? (v as any).permissions
      : defaultModulesForCompanyRole(role)

    form.value = {
      name: '',
      email: '',
      ...v,
      company_role: role,
      is_active: (v as any)?.is_active ?? true,
      password: '',
      permissions,
    }
  },
  { immediate: true, deep: true },
)

const canShowUsersModule = computed(() => form.value.company_role === 'admin')
const moduleOptions = computed(() =>
  COMPANY_MODULES.filter((m) => (m.key === 'users' ? canShowUsersModule.value : true)),
)

watch(
  () => form.value.company_role,
  (role) => {
    if (role !== 'admin') {
      form.value.permissions = (form.value.permissions ?? []).filter((p: string) => p !== 'users')
    }
    if (!Array.isArray(form.value.permissions) || form.value.permissions.length === 0) {
      form.value.permissions = defaultModulesForCompanyRole(role)
    }
  },
)

function submit() {
  const payload: any = {
    name: form.value.name,
    email: form.value.email,
    company_role: form.value.company_role,
    is_active: !!form.value.is_active,
    permissions: Array.isArray(form.value.permissions) ? form.value.permissions : [],
  }

  if (
    props.passwordRequired ||
    (form.value.password && String(form.value.password).trim().length > 0)
  ) {
    payload.password = form.value.password
  }

  emit('submit', payload)
}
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
      <select v-model="form.company_role" class="mt-1 block w-full">
        <option value="admin">Admin</option>
        <option value="staff">Staff</option>
      </select>
    </div>

    <div>
      <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 mt-7">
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

    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">Sidebar Access</label>
      <div class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3">
        <label v-for="m in moduleOptions" :key="m.key" class="inline-flex items-center gap-2">
          <input v-model="form.permissions" type="checkbox" :value="m.key" />
          <span class="text-sm text-gray-700">{{ m.label }}</span>
        </label>
      </div>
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
