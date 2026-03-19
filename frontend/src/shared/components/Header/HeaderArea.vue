<script setup lang="ts">
import { useSidebarStore } from '@/shared/stores/sidebar'
import { Icon } from '@iconify/vue'
import { useAuthStore } from '@/features/auth/stores/authStore'

const sidebarStore = useSidebarStore()
const authStore = useAuthStore()
</script>

<template>
  <header class="sticky top-0 z-40 flex w-full bg-white shadow-sm dark:bg-gray-800">
    <div class="flex flex-grow items-center justify-between px-4 py-4 md:px-6 2xl:px-11">
      <div class="flex items-center gap-2 sm:gap-4 lg:hidden">
        <!-- Hamburger Toggle Button -->
        <button
          class="z-99999 block rounded-sm border border-gray-200 bg-white p-1.5 shadow-sm dark:border-gray-700 dark:bg-gray-800 lg:hidden"
          @click="sidebarStore.isSidebarOpen = true"
        >
          <Icon icon="mdi:menu" class="text-2xl" />
        </button>
      </div>

      <div class="hidden sm:block">
        <form action="#" method="POST">
          <div class="relative">
            <button class="absolute left-0 top-1/2 -translate-y-1/2">
              <Icon icon="mdi:magnify" class="text-xl text-gray-400" />
            </button>
            <input
              type="text"
              placeholder="Type to search..."
              class="w-full bg-transparent pl-9 pr-4 font-medium focus:outline-none"
            />
          </div>
        </form>
      </div>

      <div class="flex items-center gap-3 2x:gap-7">
        <ul class="flex items-center gap-2 2x:gap-4">
          <!-- Notification Menu Area -->
          <li>
            <button
              class="relative flex h-8 w-8 items-center justify-center rounded-full border border-gray-200 bg-gray-50 text-gray-500 hover:text-blue-500 dark:border-gray-700 dark:bg-gray-800"
            >
              <Icon icon="mdi:bell-outline" class="text-xl" />
              <span class="absolute -right-0.5 -top-0.5 h-2 w-2 rounded-full bg-red-500"></span>
            </button>
          </li>
        </ul>

        <!-- User Area -->
        <div class="relative flex items-center gap-4">
          <div class="hidden text-right lg:block">
            <span class="block text-sm font-medium text-gray-800 dark:text-white">{{
              authStore.user?.name
            }}</span>
            <span class="block text-xs font-medium text-gray-400">{{ authStore.user?.role }}</span>
          </div>

          <span
            class="h-10 w-10 rounded-full bg-blue-500 text-white flex items-center justify-center text-xl font-bold"
          >
            {{ authStore.user?.name?.charAt(0) }}
          </span>
        </div>
      </div>
    </div>
  </header>
</template>
