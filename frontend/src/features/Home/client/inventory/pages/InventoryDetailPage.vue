<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import { useRoute, useRouter } from 'vue-router'
import { Icon } from '@iconify/vue'
import { useInventoryStore } from '../stores/inventoryStore'
import ItemForm from '../components/ItemForm.vue'
import type { Item } from '../models/item'

const route = useRoute()
const router = useRouter()
const inventoryStore = useInventoryStore()
const { item, loading } = storeToRefs(inventoryStore)

const id = computed(() => Number(route.params.id))
const editing = ref(false)
const saving = ref(false)

async function load() {
  if (!Number.isFinite(id.value)) return
  await inventoryStore.fetchById(id.value)
}

async function save(data: Partial<Item>) {
  if (!item.value) return
  saving.value = true
  try {
    await inventoryStore.update(item.value.id, data)
    await inventoryStore.fetchById(item.value.id)
    editing.value = false
  } finally {
    saving.value = false
  }
}

async function remove() {
  if (!item.value) return
  if (!confirm('Are you sure?')) return
  await inventoryStore.remove(item.value.id)
  router.push('/inventory')
}

onMounted(load)
</script>

<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Item Detail</h1>
      <div class="flex items-center gap-2">
        <button
          type="button"
          class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50"
          @click="router.push('/inventory')"
        >
          Back
        </button>
        <button
          v-if="item && !editing"
          type="button"
          class="flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
          @click="editing = true"
        >
          <Icon icon="mdi:pencil" />
          Edit
        </button>
        <button
          v-if="item"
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

    <div v-else-if="item" class="space-y-6">
      <div v-if="editing" class="rounded-lg bg-white p-6 shadow-sm">
        <ItemForm
          :value="item"
          submit-text="Save"
          :loading="saving"
          @submit="save"
          @cancel="editing = false"
        />
      </div>

      <div v-else class="rounded-lg bg-white p-6 shadow-sm space-y-4">
        <div>
          <div class="text-sm font-medium text-gray-500">Name</div>
          <div class="text-lg font-semibold text-gray-900">{{ item.name }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Description</div>
          <div class="text-gray-900 whitespace-pre-wrap">{{ item.description ?? '-' }}</div>
        </div>
        <div>
          <div class="text-sm font-medium text-gray-500">Stock</div>
          <div class="text-gray-900">{{ item.quantity }} {{ item.unit }}</div>
        </div>
      </div>
    </div>

    <div v-else class="rounded-lg bg-white p-6 shadow-sm">Not found.</div>
  </div>
</template>

