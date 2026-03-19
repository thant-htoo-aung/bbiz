<script setup lang="ts">
import { storeToRefs } from 'pinia'
import { useAuthStore } from '@/features/auth/stores/authStore'
import { Icon } from '@iconify/vue'

const authStore = useAuthStore()
const { user } = storeToRefs(authStore)
</script>

<template>
  <div class="max-w-2xl mx-auto space-y-6">
    <h1 class="text-2xl font-bold">User Profile</h1>

    <div class="rounded-lg bg-white p-8 shadow-sm">
      <div class="flex flex-col items-center mb-8">
        <div
          class="h-24 w-24 rounded-full bg-blue-500 text-white flex items-center justify-center text-4xl font-bold mb-4 shadow-md"
        >
          {{ user?.name?.charAt(0) }}
        </div>
        <h2 class="text-2xl font-bold text-gray-800">{{ user?.name }}</h2>
        <span class="text-blue-600 font-medium">{{ user?.role }}</span>
      </div>

      <div class="space-y-4">
        <div class="flex items-center gap-4 p-4 rounded-md bg-gray-50 border border-gray-100">
          <Icon icon="mdi:email" class="text-2xl text-gray-400" />
          <div>
            <p class="text-xs text-gray-500 uppercase font-semibold">Email Address</p>
            <p class="text-gray-800 font-medium">{{ user?.email }}</p>
          </div>
        </div>

        <div class="flex items-center gap-4 p-4 rounded-md bg-gray-50 border border-gray-100">
          <Icon icon="mdi:shield-account" class="text-2xl text-gray-400" />
          <div>
            <p class="text-xs text-gray-500 uppercase font-semibold">System Role</p>
            <p class="text-gray-800 font-medium">{{ user?.role }}</p>
          </div>
        </div>

        <div class="flex items-center gap-4 p-4 rounded-md bg-gray-50 border border-gray-100">
          <Icon icon="mdi:account-key" class="text-2xl text-gray-400" />
          <div>
            <p class="text-xs text-gray-500 uppercase font-semibold">User ID</p>
            <p class="text-gray-800 font-medium">#{{ user?.id }}</p>
          </div>
        </div>
      </div>

      <div class="mt-8 pt-6 border-t border-gray-100 flex justify-center">
        <button
          class="flex items-center gap-2 rounded-md border border-gray-300 px-6 py-2 text-gray-700 hover:bg-gray-50 font-medium"
        >
          <Icon icon="mdi:pencil" />
          Edit Profile
        </button>
      </div>
    </div>
  </div>
</template>
