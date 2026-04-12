<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import { useRoute, useRouter } from 'vue-router'
import { Icon } from '@iconify/vue'
import UserForm from '../components/UserForm.vue'
import { useAdminUserStore } from '../stores/userStore'

const route = useRoute()
const router = useRouter()
const userStore = useAdminUserStore()
const { user, loading } = storeToRefs(userStore)

const id = computed(() => Number(route.params.id))
const editing = ref(false)
const saving = ref(false)

async function load() {
  if (!Number.isFinite(id.value)) return
  await userStore.fetchById(id.value)
}

async function save(payload: any) {
  if (!user.value) return
  saving.value = true
  try {
    await userStore.update(user.value.id, payload)
    await userStore.fetchById(user.value.id)
    editing.value = false
  } finally {
    saving.value = false
  }
}

async function remove() {
  if (!user.value) return
  if (!confirm('Are you sure?')) return
  await userStore.remove(user.value.id)
  router.push('/admin/users')
}

onMounted(load)
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">User Detail</h1>
      <div class="flex items-center gap-2">
        <button
          type="button"
          class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50"
          @click="router.push('/admin/users')"
        >
          Back
        </button>
        <button
          v-if="user && !editing"
          type="button"
          class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
          @click="editing = true"
        >
          <Icon icon="mdi:pencil" />
          Edit
        </button>
        <button
          v-if="user"
          type="button"
          class="flex items-center gap-2 rounded-md bg-red-600 px-4 py-2 text-white hover:bg-red-700"
          @click="remove"
        >
          <Icon icon="mdi:delete" />
          Delete
        </button>
      </div>
    </div>

    <div v-if="loading" class="rounded-lg bg-white p-6 shadow-sm">Loading...</div>

    <div v-else-if="user" class="space-y-6">
      <div v-if="editing" class="rounded-lg bg-white p-6 shadow-sm">
        <UserForm
          :value="user"
          submit-text="Save"
          :loading="saving"
          :password-required="false"
          @submit="save"
          @cancel="editing = false"
        />
      </div>

      <div v-else class="rounded-lg bg-white p-6 shadow-sm space-y-4">
        <div>
          <div class="text-sm font-medium text-gray-500">Name</div>
          <div class="text-lg font-semibold text-gray-900">{{ user.name }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Email</div>
          <div class="text-gray-900">{{ user.email }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Role</div>
          <div class="text-gray-900">{{ user.role }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Company</div>
          <div class="text-gray-900">{{ user.company?.name ?? '-' }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Active</div>
          <div class="text-gray-900">{{ user.is_active ? 'Yes' : 'No' }}</div>
        </div>
      </div>
    </div>

    <div v-else class="rounded-lg bg-white p-6 shadow-sm">Not found.</div>
  </div>
</template>

