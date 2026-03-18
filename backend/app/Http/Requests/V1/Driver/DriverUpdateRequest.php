<?php

namespace App\Http\Requests\V1\Driver;

use Illuminate\Foundation\Http\FormRequest;

class DriverUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $driver = $this->route('driver');
        return $driver ? ($this->user()?->can('update', $driver) ?? false) : false;
    }

    public function rules(): array
    {
        $driver = $this->route('driver');
        $driverId = $driver?->id;

        return [
            'name' => ['sometimes', 'string'],
            'phone' => ['nullable', 'string'],
            'license_number' => ['sometimes', 'string', 'unique:drivers,license_number,' . $driverId],
            'status' => ['sometimes', 'string'],
        ];
    }
}

