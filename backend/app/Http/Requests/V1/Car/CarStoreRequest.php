<?php

namespace App\Http\Requests\V1\Car;

use App\Models\Car;
use Illuminate\Foundation\Http\FormRequest;

class CarStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Car::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'plate_number' => ['required', 'string', 'unique:cars,plate_number'],
            'model' => ['required', 'string'],
            'type' => ['nullable', 'string'],
            'color' => ['nullable', 'string'],
            'status' => ['required', 'string'],
        ];
    }
}

