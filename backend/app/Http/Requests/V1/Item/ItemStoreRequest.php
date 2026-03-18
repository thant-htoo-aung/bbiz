<?php

namespace App\Http\Requests\V1\Item;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;

class ItemStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Item::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'quantity' => ['required', 'integer'],
            'unit' => ['required', 'string'],
        ];
    }
}

