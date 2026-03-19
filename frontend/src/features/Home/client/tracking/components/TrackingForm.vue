<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue'
import { storeToRefs } from 'pinia'
import type { Car } from '@/features/Home/client/car/models/car'
import type { Driver } from '@/features/Home/client/driver/models/driver'
import type { Item } from '@/features/Home/client/inventory/models/item'
import { useCarStore } from '@/features/Home/client/car/stores/carStore'
import { useDriverStore } from '@/features/Home/client/driver/stores/driverStore'
import { useInventoryStore } from '@/features/Home/client/inventory/stores/inventoryStore'
import type { Gate } from '@/features/Home/client/gate/models/gate'
import { useGateStore } from '@/features/Home/client/gate/stores/gateStore'
import type { Tracking, TrackingItemInput } from '../models/tracking'

const props = withDefaults(
  defineProps<{
    value?: Partial<Tracking>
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
  (e: 'submit', value: any): void
  (e: 'cancel'): void
}>()

const carStore = useCarStore()
const driverStore = useDriverStore()
const inventoryStore = useInventoryStore()
const gateStore = useGateStore()
const { cars } = storeToRefs(carStore)
const { drivers } = storeToRefs(driverStore)
const { items } = storeToRefs(inventoryStore)
const { gates } = storeToRefs(gateStore)

const form = ref<any>({
  car_id: null,
  driver_id: null,
  status: 'planned',
  departure_location: '',
  arrival_location: '',
  items: [] as TrackingItemInput[],
})

const itemToAddId = ref<number | null>(null)
const itemToAddQty = ref<number>(1)

const itemsById = computed(() => {
  const map = new Map<number, Item>()
  for (const it of items.value) map.set(it.id, it)
  return map
})

const selectedItemIds = computed(
  () => new Set(form.value.items.map((x: TrackingItemInput) => x.item_id)),
)

function normalizeFromValue(v: Partial<Tracking>) {
  const itemsInput: TrackingItemInput[] =
    v.items?.map((x) => ({ item_id: x.id, quantity: x.quantity })) ?? []

  form.value = {
    car_id: v.car_id ?? v.car?.id ?? null,
    driver_id: v.driver_id ?? v.driver?.id ?? null,
    departure_location: v.departure_location ?? '',
    arrival_location: v.arrival_location ?? '',
    status: v.status ?? 'planned',
    items: itemsInput,
  }
}

watch(
  () => props.value,
  (v) => normalizeFromValue(v ?? {}),
  { immediate: true, deep: true },
)

function addItem() {
  if (!itemToAddId.value) return
  if (selectedItemIds.value.has(itemToAddId.value)) return
  form.value.items.push({
    item_id: itemToAddId.value,
    quantity: Math.max(1, Number(itemToAddQty.value || 1)),
  })
  itemToAddId.value = null
  itemToAddQty.value = 1
}

function removeItem(itemId: number) {
  form.value.items = form.value.items.filter((x: TrackingItemInput) => x.item_id !== itemId)
}

function submit() {
  const payload = {
    car_id: Number(form.value.car_id),
    driver_id: Number(form.value.driver_id),
    departure_location: form.value.departure_location,
    arrival_location: form.value.arrival_location ? form.value.arrival_location : null,
    status: form.value.status,
    items: (form.value.items as TrackingItemInput[]).map((x) => ({
      item_id: Number(x.item_id),
      quantity: Math.max(1, Number(x.quantity)),
    })),
  }
  emit('submit', payload)
}

onMounted(async () => {
  if (cars.value.length === 0) await carStore.fetchAll()
  if (drivers.value.length === 0) await driverStore.fetchAll()
  if (items.value.length === 0) await inventoryStore.fetchAll()
  if (gates.value.length === 0) await gateStore.fetchAll()
})

const carLabel = (car: Car) => `${car.plate_number} - ${car.model}`
const driverLabel = (driver: Driver) => `${driver.name} - ${driver.license_number}`
const gateLabel = (gate: Gate) => (gate.location ? `${gate.name} - ${gate.location}` : gate.name)
</script>

<template>
  <form @submit.prevent="submit" class="space-y-6">
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
      <div>
        <label class="block text-sm font-medium text-gray-700">Car</label>
        <select
          v-model="form.car_id"
          required
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
        >
          <option :value="null" disabled>Select car</option>
          <option v-for="car in cars" :key="car.id" :value="car.id">
            {{ carLabel(car) }}
          </option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Driver</label>
        <select
          v-model="form.driver_id"
          required
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
        >
          <option :value="null" disabled>Select driver</option>
          <option v-for="driver in drivers" :key="driver.id" :value="driver.id">
            {{ driverLabel(driver) }}
          </option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Departure Gate</label>
        <select
          v-model="form.departure_location"
          required
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
        >
          <option value="" disabled>Select departure gate</option>
          <option v-for="gate in gates" :key="gate.id" :value="gate.name">
            {{ gateLabel(gate) }}
          </option>
        </select>
      </div>

      <div class="md:col-span-2 lg:col-span-3">
        <label class="block text-sm font-medium text-gray-700">Arrival Gate</label>
        <select
          v-model="form.arrival_location"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
        >
          <option value="">Select arrival gate</option>
          <option v-for="gate in gates" :key="gate.id" :value="gate.name">
            {{ gateLabel(gate) }}
          </option>
        </select>
      </div>
    </div>

    <div class="rounded-lg bg-gray-50 p-4 space-y-4">
      <div class="flex items-center justify-between">
        <div class="text-lg font-semibold text-gray-900">Items</div>
      </div>

      <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
        <div class="md:col-span-2">
          <label class="block text-sm font-medium text-gray-700">Item</label>
          <select
            v-model="itemToAddId"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          >
            <option :value="null">Select item</option>
            <option
              v-for="it in items"
              :key="it.id"
              :value="it.id"
              :disabled="selectedItemIds.has(it.id)"
            >
              {{ it.name }} ({{ it.unit }})
            </option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Qty</label>
          <input
            v-model.number="itemToAddQty"
            type="number"
            min="1"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />
        </div>
      </div>

      <div class="flex justify-end">
        <button
          type="button"
          class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
          @click="addItem"
        >
          Add Item
        </button>
      </div>

      <div v-if="form.items.length > 0" class="space-y-2">
        <div
          v-for="row in form.items"
          :key="row.item_id"
          class="flex items-center justify-between rounded-md bg-white px-3 py-2"
        >
          <div class="font-medium text-gray-900">
            {{ itemsById.get(row.item_id)?.name ?? `Item #${row.item_id}` }}
          </div>
          <div class="flex items-center gap-3">
            <input
              v-model.number="row.quantity"
              type="number"
              min="1"
              class="w-24 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            />
            <button
              type="button"
              class="text-red-600 hover:text-red-900"
              @click="removeItem(row.item_id)"
            >
              Remove
            </button>
          </div>
        </div>
      </div>
      <div v-else class="text-sm text-gray-500">No items selected.</div>
    </div>

    <div class="flex justify-end gap-2">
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
