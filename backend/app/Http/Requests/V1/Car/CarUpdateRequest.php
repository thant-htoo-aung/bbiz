<?php

namespace App\Http\Requests\V1\Car;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CarUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $car = $this->route('car');

        return $car ? ($this->user()?->can('update', $car) ?? false) : false;
    }

    public function rules(): array
    {
        $car = $this->route('car');
        $carId = $car?->id;
        $companyId = $car?->company_id ?? $this->user()?->company_id;

        return [
            'plate_number' => [
                'sometimes',
                'string',
                Rule::unique('cars', 'plate_number')->ignore($carId)->where('company_id', $companyId),
            ],
            'model' => ['sometimes', 'string'],
            'type' => ['nullable', 'string'],
            'color' => ['nullable', 'string'],
            'status' => ['sometimes', 'string'],
        ];
    }
}
