<?php

namespace App\Http\Requests\V1\Driver;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
        $companyId = $driver?->company_id ?? $this->user()?->company_id;

        return [
            'name' => ['sometimes', 'string'],
            'phone' => ['nullable', 'string'],
            'license_number' => [
                'sometimes',
                'string',
                Rule::unique('drivers', 'license_number')->where('company_id', $companyId)->ignore($driverId),
            ],
            'status' => ['sometimes', 'string'],
        ];
    }
}
