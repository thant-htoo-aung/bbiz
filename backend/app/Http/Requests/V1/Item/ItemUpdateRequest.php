<?php

namespace App\Http\Requests\V1\Item;

use Illuminate\Foundation\Http\FormRequest;

class ItemUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('item');

        return $item ? ($this->user()?->can('update', $item) ?? false) : false;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string'],
            'description' => ['nullable', 'string'],
            'quantity' => ['sometimes', 'integer'],
            'unit' => ['sometimes', 'string'],
        ];
    }
}
