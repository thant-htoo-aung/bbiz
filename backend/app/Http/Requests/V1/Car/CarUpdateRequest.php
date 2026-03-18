<?php

namespace App\Http\Requests\V1\Car;

use Illuminate\Foundation\Http\FormRequest;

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

        return [
            'plate_number' => ['sometimes', 'string', 'unique:cars,plate_number,' . $carId],
            'model' => ['sometimes', 'string'],
            'type' => ['nullable', 'string'],
            'color' => ['nullable', 'string'],
            'status' => ['sometimes', 'string'],
        ];
    }
}

