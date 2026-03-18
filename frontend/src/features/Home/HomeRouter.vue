<script setup lang="ts">
import { RouterView } from 'vue-router'
import HeaderArea from '@/shared/components/Header/HeaderArea.vue'
import SidebarArea from '@/shared/components/Sidebar/SidebarArea.vue'
</script>

<template>
  <div class="flex h-screen overflow-hidden bg-gray-50 dark:bg-gray-900">
    <SidebarArea />

    <div class="relative flex flex-1 flex-col overflow-y-auto overflow-x-hidden">
      <HeaderArea />
      <main class="flex-1 overflow-x-hidden overflow-y-auto">
        <div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
          <RouterView />
        </div>
      </main>
    </div>
  </div>
</template>

