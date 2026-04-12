<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import UserForm from '../components/UserForm.vue'
import { useAdminUserStore } from '../stores/userStore'

const router = useRouter()
const userStore = useAdminUserStore()
const saving = ref(false)

async function createUser(payload: any) {
  saving.value = true
  try {
    await userStore.create(payload)
    router.push('/admin/users')
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Add User</h1>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-sm">
      <UserForm
        submit-text="Create"
        :loading="saving"
        :password-required="true"
        @submit="createUser"
        @cancel="router.push('/admin/users')"
      />
    </div>
  </div>
</template>

