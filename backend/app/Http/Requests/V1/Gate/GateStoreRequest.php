<?php

namespace App\Http\Requests\V1\Gate;

use App\Models\Gate;
use Illuminate\Foundation\Http\FormRequest;

class GateStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Gate::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'location' => ['nullable', 'string'],
            'status' => ['required', 'string'],
        ];
    }
}

