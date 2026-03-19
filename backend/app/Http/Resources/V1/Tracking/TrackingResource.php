<?php

namespace App\Http\Resources\V1\Tracking;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrackingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $items = $this->items?->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'unit' => $item->unit,
                'quantity' => $item->pivot?->quantity,
            ];
        });

        return [
            'id' => $this->id,
            'car_id' => $this->car_id,
            'driver_id' => $this->driver_id,
            'departure_at' => $this->departure_at,
            'arrival_at' => $this->arrival_at,
            'departure_location' => $this->departure_location,
            'arrival_location' => $this->arrival_location,
            'status' => $this->status,
            'car' => $this->car
                ? [
                    'id' => $this->car->id,
                    'plate_number' => $this->car->plate_number,
                    'model' => $this->car->model,
                ]
                : null,
            'driver' => $this->driver
                ? [
                    'id' => $this->driver->id,
                    'name' => $this->driver->name,
                    'license_number' => $this->driver->license_number,
                ]
                : null,
            'items' => $items ?? [],
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
