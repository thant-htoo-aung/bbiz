export interface TrackingItem {
  id: number
  name: string
  unit: string
  quantity: number
}

export interface TrackingCar {
  id: number
  plate_number: string
  model: string
}

export interface TrackingDriver {
  id: number
  name: string
  license_number: string
}

export interface Tracking {
  id: number
  car_id: number | null
  driver_id: number | null
  departure_at: string | null
  arrival_at: string | null
  departure_location: string
  arrival_location: string | null
  status: 'planned' | 'departed' | 'arrived'
  car: TrackingCar | null
  driver: TrackingDriver | null
  items: TrackingItem[]
  created_at?: string
  updated_at?: string
}

export interface TrackingItemInput {
  item_id: number
  quantity: number
}
