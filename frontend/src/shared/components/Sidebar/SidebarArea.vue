<script setup lang="ts">
import { useSidebarStore } from '@/shared/stores/sidebar'
import { Icon } from '@iconify/vue'
import { useAuthStore } from '@/features/auth/stores/authStore'
import { useRouter } from 'vue-router'
import { computed } from 'vue'

const sidebarStore = useSidebarStore()
const authStore = useAuthStore()
const router = useRouter()

const isSystemAdmin = computed(() => authStore.user?.role === 'System Admin')
const isCompanyAdmin = computed(() =>
  ['owner', 'admin'].includes(authStore.user?.company_role ?? ''),
)
const userPermissions = computed(() => authStore.user?.permissions ?? [])

function canAccess(permission?: string) {
  if (!permission) return true
  if (isCompanyAdmin.value) return true
  return userPermissions.value.includes(permission)
}

const menuItems = [
  { name: 'Dashboard', icon: 'mdi:view-dashboard', route: '/', permission: 'dashboard' },
  { name: 'Invoices', icon: 'mdi:receipt-text', route: '/invoices', permission: 'invoices' },
  { name: 'Tracking', icon: 'mdi:map-marker-path', route: '/trackings', permission: 'trackings' },
]

const managementItems = [
  { name: 'Company', icon: 'mdi:domain', route: '/company', permission: 'company' },
  { name: 'Gates', icon: 'mdi:gate', route: '/gates', permission: 'gates' },
  { name: 'Cars', icon: 'mdi:car', route: '/cars', permission: 'cars' },
  { name: 'Drivers', icon: 'mdi:account-tie', route: '/drivers', permission: 'drivers' },
  { name: 'Customers', icon: 'mdi:account-group', route: '/customers', permission: 'customers' },
  {
    name: 'Inventory',
    icon: 'mdi:package-variant-closed',
    route: '/inventory',
    permission: 'inventory',
  },
  {
    name: 'Audit History',
    icon: 'mdi:clipboard-text-clock',
    route: '/audit-logs',
    permission: 'audit_logs',
  },
]

const managementItemsComputed = computed(() => {
  const base = managementItems.filter((i) => canAccess((i as any).permission))
  if (isCompanyAdmin.value) {
    return [
      ...base,
      { name: 'Users', icon: 'mdi:account-multiple', route: '/users', permission: 'users' },
    ].filter((i) => canAccess((i as any).permission))
  }
  return base
})

const menuItemsComputed = computed(() => menuItems.filter((i) => canAccess((i as any).permission)))

const adminItems = [
  { name: 'Admin Portal', icon: 'mdi:shield-crown-outline', route: '/admin' },
  { name: 'Companies', icon: 'mdi:domain', route: '/admin/companies' },
  { name: 'Users', icon: 'mdi:account-multiple', route: '/admin/users' },
  { name: 'Audit Logs', icon: 'mdi:clipboard-text-clock', route: '/admin/audit-logs' },
]

async function logout() {
  await authStore.logout()
  router.push('/login')
}
</script>

<template>
  <aside
    class="absolute left-0 top-0 z-50 flex h-screen flex-col overflow-y-hidden bg-gray-900 text-white transition-all duration-300 ease-in-out md:static md:translate-x-0"
    :class="{
      'translate-x-0': sidebarStore.isSidebarOpen,
      '-translate-x-full': !sidebarStore.isSidebarOpen,
      'w-64': !sidebarStore.isCollapsed,
      'w-20': sidebarStore.isCollapsed,
    }"
  >
    <!-- SIDEBAR HEADER -->
    <div class="flex items-center justify-between px-6 py-5.5 lg:py-6.5">
      <router-link to="/" class="flex items-center gap-2">
        <Icon icon="mdi:alpha-b-box" class="text-3xl text-blue-500" />
        <span v-if="!sidebarStore.isCollapsed" class="text-xl font-bold">BBIZ</span>
      </router-link>

      <button class="block md:hidden" @click="sidebarStore.isSidebarOpen = false">
        <Icon icon="mdi:close" class="text-2xl" />
      </button>
    </div>

    <!-- SIDEBAR MENU -->
    <div class="no-scrollbar flex flex-col overflow-y-auto duration-300 ease-linear h-full">
      <nav class="mt-5 px-4 py-4 lg:mt-9 lg:px-6">
        <div>
          <h3
            class="mb-4 ml-4 text-sm font-semibold text-gray-400"
            v-if="!sidebarStore.isCollapsed"
          >
            MENU
          </h3>

          <ul class="mb-6 flex flex-col gap-1.5">
            <li v-for="item in menuItemsComputed" :key="item.name">
              <router-link
                :to="item.route"
                :title="sidebarStore.isCollapsed ? item.name : undefined"
                class="group relative flex items-center gap-2.5 rounded-sm py-2 font-medium text-gray-300 duration-300 ease-in-out hover:bg-gray-800 hover:text-white"
                :class="sidebarStore.isCollapsed ? 'justify-center px-3' : 'px-4'"
                :active-class="item.route === '/' ? '' : 'bg-gray-800 text-white'"
                :exact-active-class="item.route === '/' ? 'bg-gray-800 text-white' : ''"
              >
                <span class="flex h-6 w-6 items-center justify-center">
                  <Icon :icon="item.icon" class="h-6 w-6" />
                </span>
                <span v-if="!sidebarStore.isCollapsed">{{ item.name }}</span>
              </router-link>
            </li>
          </ul>
        </div>

        <div>
          <h3
            class="mb-4 ml-4 text-sm font-semibold text-gray-400"
            v-if="!sidebarStore.isCollapsed"
          >
            MANAGEMENT
          </h3>

          <ul class="mb-6 flex flex-col gap-1.5">
            <li v-for="item in managementItemsComputed" :key="item.name">
              <router-link
                :to="item.route"
                :title="sidebarStore.isCollapsed ? item.name : undefined"
                class="group relative flex items-center gap-2.5 rounded-sm py-2 font-medium text-gray-300 duration-300 ease-in-out hover:bg-gray-800 hover:text-white"
                :class="sidebarStore.isCollapsed ? 'justify-center px-3' : 'px-4'"
                active-class="bg-gray-800 text-white"
              >
                <span class="flex h-6 w-6 items-center justify-center">
                  <Icon :icon="item.icon" class="h-6 w-6" />
                </span>
                <span v-if="!sidebarStore.isCollapsed">{{ item.name }}</span>
              </router-link>
            </li>
          </ul>
        </div>

        <div v-if="isSystemAdmin">
          <h3
            class="mb-4 ml-4 text-sm font-semibold text-gray-400"
            v-if="!sidebarStore.isCollapsed"
          >
            ADMIN
          </h3>

          <ul class="mb-6 flex flex-col gap-1.5">
            <li v-for="item in adminItems" :key="item.name">
              <router-link
                :to="item.route"
                :title="sidebarStore.isCollapsed ? item.name : undefined"
                class="group relative flex items-center gap-2.5 rounded-sm py-2 font-medium text-gray-300 duration-300 ease-in-out hover:bg-gray-800 hover:text-white"
                :class="sidebarStore.isCollapsed ? 'justify-center px-3' : 'px-4'"
                active-class="bg-gray-800 text-white"
              >
                <span class="flex h-6 w-6 items-center justify-center">
                  <Icon :icon="item.icon" class="h-6 w-6" />
                </span>
                <span v-if="!sidebarStore.isCollapsed">{{ item.name }}</span>
              </router-link>
            </li>
          </ul>
        </div>

        <div class="mt-auto">
          <h3
            class="mb-4 ml-4 text-sm font-semibold text-gray-400"
            v-if="!sidebarStore.isCollapsed"
          >
            ACCOUNT
          </h3>
          <ul class="mb-6 flex flex-col gap-1.5">
            <li>
              <router-link
                to="/profile"
                :title="sidebarStore.isCollapsed ? 'My Profile' : undefined"
                class="group relative flex w-full items-center gap-2.5 rounded-sm py-2 font-medium text-gray-300 duration-300 ease-in-out hover:bg-gray-800 hover:text-white"
                :class="sidebarStore.isCollapsed ? 'justify-center px-3' : 'px-4'"
                active-class="bg-gray-800 text-white"
              >
                <span class="flex h-6 w-6 items-center justify-center">
                  <Icon icon="mdi:account-circle" class="h-6 w-6" />
                </span>
                <span v-if="!sidebarStore.isCollapsed">My Profile</span>
              </router-link>
            </li>
            <li>
              <button
                @click="logout"
                :title="sidebarStore.isCollapsed ? 'Logout' : undefined"
                class="group relative flex w-full items-center gap-2.5 rounded-sm py-2 font-medium text-gray-300 duration-300 ease-in-out hover:bg-gray-800 hover:text-white"
                :class="sidebarStore.isCollapsed ? 'justify-center px-3' : 'px-4'"
              >
                <span class="flex h-6 w-6 items-center justify-center">
                  <Icon icon="mdi:logout" class="h-6 w-6" />
                </span>
                <span v-if="!sidebarStore.isCollapsed">Logout</span>
              </button>
            </li>
          </ul>
        </div>
      </nav>
    </div>

    <!-- Sidebar Toggle -->
    <button
      class="absolute bottom-4 right-4 z-50 hidden md:flex h-8 w-8 items-center justify-center rounded-full bg-gray-800 text-white shadow-md"
      @click="sidebarStore.toggleCollapsed()"
    >
      <Icon
        :icon="sidebarStore.isCollapsed ? 'mdi:chevron-right' : 'mdi:chevron-left'"
        class="text-xl"
      />
    </button>
  </aside>
</template>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
</style>
