<?php

namespace App\Http\Requests\V1\Tracking;

use Illuminate\Foundation\Http\FormRequest;

class TrackingUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $tracking = $this->route('tracking');

        return $tracking ? ($this->user()?->can('update', $tracking) ?? false) : false;
    }

    public function rules(): array
    {
        return [
            'car_id' => ['sometimes', 'integer', 'exists:cars,id'],
            'driver_id' => ['sometimes', 'integer', 'exists:drivers,id'],
            'departure_at' => ['sometimes', 'date', 'required_with:arrival_at'],
            'arrival_at' => ['nullable', 'date', 'after_or_equal:departure_at'],
            'departure_location' => ['sometimes', 'string'],
            'arrival_location' => ['nullable', 'string'],
            'status' => ['sometimes', 'string', 'in:planned,departed,arrived'],
            'items' => ['nullable', 'array'],
            'items.*.item_id' => ['required', 'integer', 'exists:items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }
}
