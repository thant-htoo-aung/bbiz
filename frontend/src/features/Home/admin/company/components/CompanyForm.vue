<script setup lang="ts">
import { ref, watch } from 'vue'
import type { Company } from '../models/company'

const props = withDefaults(
  defineProps<{
    value?: Partial<Company>
    submitText?: string
    loading?: boolean
    showCancel?: boolean
    includeOwner?: boolean
  }>(),
  {
    value: () => ({}),
    submitText: 'Save',
    loading: false,
    showCancel: true,
    includeOwner: false,
  },
)

const emit = defineEmits<{
  (e: 'submit', value: any): void
  (e: 'cancel'): void
}>()

const form = ref<any>({
  name: '',
  email: '',
  phone: '',
  address: '',
  is_active: true,
  owner_name: '',
  owner_email: '',
  owner_password: '',
})

watch(
  () => props.value,
  (v) => {
    form.value = {
      name: '',
      email: '',
      phone: '',
      address: '',
      owner_name: '',
      owner_email: '',
      owner_password: '',
      ...v,
      is_active: (v as any)?.is_active ?? true,
    }
  },
  { immediate: true, deep: true },
)

function submit() {
  const payload: any = {
    name: form.value.name,
    email: form.value.email || null,
    phone: form.value.phone || null,
    address: form.value.address || null,
    is_active: !!form.value.is_active,
  }

  if (props.includeOwner) {
    payload.owner = {
      name: form.value.owner_name,
      email: form.value.owner_email,
      password: form.value.owner_password,
    }
  }

  emit('submit', payload)
}
</script>

<template>
  <form @submit.prevent="submit" class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">Company Name</label>
      <input v-model="form.name" required class="mt-1 block w-full" />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Email</label>
      <input v-model="form.email" type="email" class="mt-1 block w-full" />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Phone</label>
      <input v-model="form.phone" class="mt-1 block w-full" />
    </div>

    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">Address</label>
      <textarea v-model="form.address" class="mt-1 block w-full"></textarea>
    </div>

    <div class="md:col-span-2">
      <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
        <input v-model="form.is_active" type="checkbox" />
        Active
      </label>
    </div>

    <template v-if="includeOwner">
      <div class="md:col-span-2">
        <h2 class="text-lg font-semibold">Owner</h2>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Owner Name</label>
        <input v-model="form.owner_name" required class="mt-1 block w-full" />
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Owner Email</label>
        <input v-model="form.owner_email" required type="email" class="mt-1 block w-full" />
      </div>

      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Owner Password</label>
        <input v-model="form.owner_password" required type="password" class="mt-1 block w-full" />
      </div>
    </template>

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
