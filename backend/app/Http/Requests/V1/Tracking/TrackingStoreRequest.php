<?php

namespace App\Http\Requests\V1\Tracking;

use App\Models\Tracking;
use Illuminate\Foundation\Http\FormRequest;

class TrackingStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Tracking::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'car_id' => ['required', 'integer', 'exists:cars,id'],
            'driver_id' => ['required', 'integer', 'exists:drivers,id'],
            'departure_at' => ['nullable', 'date', 'required_unless:status,planned'],
            'arrival_at' => ['nullable', 'date', 'after_or_equal:departure_at', 'required_if:status,arrived'],
            'departure_location' => ['required', 'string'],
            'arrival_location' => ['nullable', 'string'],
            'status' => ['required', 'string', 'in:planned,departed,arrived'],
            'items' => ['nullable', 'array'],
            'items.*.item_id' => ['required', 'integer', 'exists:items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }
}
