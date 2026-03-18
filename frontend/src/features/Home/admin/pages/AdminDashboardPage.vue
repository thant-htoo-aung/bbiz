<script setup lang="ts">
import { Icon } from '@iconify/vue'
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Admin Portal</h1>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
      <div class="rounded-lg bg-white p-6 shadow-sm">
        <div class="flex items-center gap-4">
          <div class="rounded-full bg-purple-100 p-3 text-purple-600">
            <Icon icon="mdi:shield-crown-outline" class="text-2xl" />
          </div>
          <div>
            <p class="text-sm text-gray-500">Role</p>
            <h3 class="text-xl font-bold">System Admin</h3>
          </div>
        </div>
      </div>

      <div class="rounded-lg bg-white p-6 shadow-sm">
        <div class="flex items-center gap-4">
          <div class="rounded-full bg-blue-100 p-3 text-blue-600">
            <Icon icon="mdi:cog-outline" class="text-2xl" />
          </div>
          <div>
            <p class="text-sm text-gray-500">Management</p>
            <h3 class="text-xl font-bold">Modules</h3>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

