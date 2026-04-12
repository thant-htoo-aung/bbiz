<script setup lang="ts">
import { onMounted, ref, watch } from 'vue'
import { storeToRefs } from 'pinia'
import { Icon } from '@iconify/vue'
import { useClientCompanyStore } from '../stores/companyStore'

const companyStore = useClientCompanyStore()
const { company, loading } = storeToRefs(companyStore)

const editing = ref(false)
const saving = ref(false)

const form = ref<any>({
  name: '',
  email: '',
  phone: '',
  address: '',
})

watch(
  () => company.value,
  (c) => {
    if (!c) return
    form.value = {
      name: c.name ?? '',
      email: c.email ?? '',
      phone: c.phone ?? '',
      address: c.address ?? '',
    }
  },
  { immediate: true },
)

async function save() {
  saving.value = true
  try {
    await companyStore.update({
      name: form.value.name,
      email: form.value.email || null,
      phone: form.value.phone || null,
      address: form.value.address || null,
    })
    editing.value = false
  } finally {
    saving.value = false
  }
}

onMounted(() => companyStore.fetch())
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Company Profile</h1>
      <button
        v-if="company && !editing"
        type="button"
        class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
        @click="editing = true"
      >
        <Icon icon="mdi:pencil" />
        Edit
      </button>
    </div>

    <div v-if="loading" class="rounded-lg bg-white p-6 shadow-sm">Loading...</div>

    <div v-else-if="company" class="rounded-lg bg-white p-6 shadow-sm space-y-6">
      <form v-if="editing" class="grid grid-cols-1 gap-4 md:grid-cols-2" @submit.prevent="save">
        <div class="md:col-span-2">
          <label class="block text-sm font-medium text-gray-700">Name</label>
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
        <div class="md:col-span-2 flex justify-end gap-2">
          <button
            type="button"
            class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50"
            @click="editing = false"
          >
            Cancel
          </button>
          <button
            type="submit"
            :disabled="saving"
            class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60"
          >
            Save
          </button>
        </div>
      </form>

      <div v-else class="space-y-4">
        <div>
          <div class="text-sm font-medium text-gray-500">Name</div>
          <div class="text-lg font-semibold text-gray-900">{{ company.name }}</div>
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

