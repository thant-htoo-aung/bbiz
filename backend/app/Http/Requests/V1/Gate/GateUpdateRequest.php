<?php

namespace App\Http\Requests\V1\Gate;

use Illuminate\Foundation\Http\FormRequest;

class GateUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $gate = $this->route('gate');
        return $gate ? ($this->user()?->can('update', $gate) ?? false) : false;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string'],
            'location' => ['nullable', 'string'],
            'status' => ['sometimes', 'string'],
        ];
    }
}

