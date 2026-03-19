<template>
  <div class="space-y-6">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
      <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
        <div class="flex items-center gap-4">
          <div class="rounded-full bg-blue-100 p-3 text-blue-500">
            <Icon icon="mdi:account-group" class="text-2xl" />
          </div>
          <div>
            <p class="text-sm text-gray-500">Total Users</p>
            <h3 class="text-2xl font-bold">128</h3>
          </div>
        </div>
      </div>
      <!-- Add more stat cards here -->
    </div>

    <!-- Main Content Card -->
    <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
      <h2 class="mb-4 text-xl font-bold">System Status</h2>
      <div class="space-y-2">
        <p>
          You are logged in as <strong>{{ user?.name }}</strong> with the role of
          <strong>{{ user?.role }}</strong
          >.
        </p>
        <p>
          Current email: <span class="text-blue-500">{{ user?.email }}</span>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { storeToRefs } from 'pinia'
import { useAuthStore } from '../features/auth/stores/authStore'
import { Icon } from '@iconify/vue'

const authStore = useAuthStore()
const { user } = storeToRefs(authStore)
</script>
