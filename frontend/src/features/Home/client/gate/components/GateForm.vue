<script setup lang="ts">
import { ref, watch } from 'vue'
import type { Gate } from '../models/gate'

const props = withDefaults(
  defineProps<{
    value?: Partial<Gate>
    submitText?: string
    loading?: boolean
    showCancel?: boolean
  }>(),
  {
    value: () => ({}),
    submitText: 'Save',
    loading: false,
    showCancel: true,
  },
)

const emit = defineEmits<{
  (e: 'submit', value: Partial<Gate>): void
  (e: 'cancel'): void
}>()

const form = ref<Partial<Gate>>({
  name: '',
  location: '',
  status: 'active',
})

watch(
  () => props.value,
  (v) => {
    form.value = {
      name: '',
      location: '',
      status: 'active',
      ...v,
    }
  },
  { immediate: true, deep: true },
)

function submit() {
  emit('submit', { ...form.value })
}
</script>

<template>
  <form @submit.prevent="submit" class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
      <label class="block text-sm font-medium text-gray-700">Gate Name</label>
      <input
        v-model="form.name"
        required
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Location</label>
      <input
        v-model="form.location"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Status</label>
      <select
        v-model="form.status"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      >
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
      </select>
    </div>

    <div class="md:col-span-2 flex justify-end gap-2">
      <button
        v-if="showCancel"
        type="button"
        @click="$emit('cancel')"
        class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50"
      >
        Cancel
      </button>
      <button
        type="submit"
        :disabled="loading"
        class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60"
      >
        {{ submitText }}
      </button>
    </div>
  </form>
</template>

