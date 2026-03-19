<script setup lang="ts">
import { ref, watch } from 'vue'
import type { Car } from '../models/car'

const props = withDefaults(
  defineProps<{
    value?: Partial<Car>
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
  (e: 'submit', value: Partial<Car>): void
  (e: 'cancel'): void
}>()

const form = ref<Partial<Car>>({
  plate_number: '',
  model: '',
  type: '',
  color: '',
  status: 'available',
})

watch(
  () => props.value,
  (v) => {
    form.value = {
      plate_number: '',
      model: '',
      type: '',
      color: '',
      status: 'available',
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
      <label class="block text-sm font-medium text-gray-700">Plate Number</label>
      <input
        v-model="form.plate_number"
        required
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Model</label>
      <input
        v-model="form.model"
        required
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Type</label>
      <input
        v-model="form.type"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Color</label>
      <input
        v-model="form.color"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      />
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Status</label>
      <select
        v-model="form.status"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
      >
        <option value="available">Available</option>
        <option value="in-use">In Use</option>
        <option value="maintenance">Maintenance</option>
      </select>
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

