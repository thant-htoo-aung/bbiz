<?php

namespace App\Http\Requests\V1\Driver;

use App\Models\Driver;
use Illuminate\Foundation\Http\FormRequest;

class DriverStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Driver::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'phone' => ['nullable', 'string'],
            'license_number' => ['required', 'string', 'unique:drivers,license_number'],
            'status' => ['required', 'string'],
        ];
    }
}

