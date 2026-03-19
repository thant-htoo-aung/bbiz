<script setup lang="ts">
import { ref, watch } from 'vue'
import type { Item } from '../models/item'

const props = withDefaults(
  defineProps<{
    value?: Partial<Item>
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
  (e: 'submit', value: Partial<Item>): void
  (e: 'cancel'): void
}>()

const form = ref<Partial<Item>>({
  name: '',
  description: '',
  quantity: 0,
  unit: 'pcs',
})

watch(
  () => props.value,
  (v) => {
    form.value = {
      name: '',
      description: '',
      quantity: 0,
      unit: 'pcs',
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
  <form @submit.prevent="submit" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
    <div>
      <label class="block text-sm font-medium text-gray-700">Item Name</label>
      <input
        v-model="form.name"
        required
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Quantity</label>
      <input
        v-model.number="form.quantity"
        type="number"
        required
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Unit</label>
      <input
        v-model="form.unit"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      />
    </div>

    <div class="md:col-span-2 lg:col-span-3">
      <label class="block text-sm font-medium text-gray-700">Description</label>
      <textarea
        v-model="form.description"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      ></textarea>
    </div>

    <div class="md:col-span-2 lg:col-span-3 flex justify-end gap-2">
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

