<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { storeToRefs } from 'pinia'
import { Icon } from '@iconify/vue'
import { useAuthStore } from '@/features/auth/stores/authStore'
import { useCompanyUserStore } from '../stores/userStore'

const authStore = useAuthStore()
const userStore = useCompanyUserStore()
const { users, loading } = storeToRefs(userStore)

const currentUserId = computed(() => authStore.user?.id ?? null)

async function deactivateUser(id: number) {
  if (confirm('Deactivate this user?')) {
    await userStore.deactivate(id)
  }
}

onMounted(() => userStore.fetchAll())
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Users</h1>
      <router-link
        to="/users/add"
        class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
      >
        <Icon icon="mdi:plus" />
        Add User
      </router-link>
    </div>

    <div class="rounded-lg bg-white shadow-sm overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Name
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Email
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Role
            </th>
            <th
              class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Active
            </th>
            <th
              class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"
            >
              Actions
            </th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-if="loading">
            <td class="px-6 py-4" colspan="5">Loading...</td>
          </tr>
          <tr v-for="u in users" :key="u.id">
            <td class="px-6 py-4 whitespace-nowrap">{{ u.name }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ u.email }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ u.company_role ?? '-' }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ u.is_active ? 'Yes' : 'No' }}</td>
            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
              <router-link
                :to="`/users/${u.id}`"
                class="text-blue-600 hover:text-blue-900 inline-flex"
              >
                <Icon icon="mdi:eye" />
              </router-link>
              <button
                v-if="currentUserId !== u.id && u.is_active"
                @click="deactivateUser(u.id)"
                class="text-red-600 hover:text-red-900"
              >
                <Icon icon="mdi:account-off" />
              </button>
            </td>
          </tr>
          <tr v-if="!loading && users.length === 0">
            <td class="px-6 py-4" colspan="5">No users found.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
