<?php

namespace App\Http\Requests\V1\Customer;

use Illuminate\Foundation\Http\FormRequest;

class CustomerUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $customer = $this->route('customer');
        return $customer ? ($this->user()?->can('update', $customer) ?? false) : false;
    }

    public function rules(): array
    {
        $customer = $this->route('customer');
        $customerId = $customer?->id;

        return [
            'name' => ['sometimes', 'string'],
            'email' => ['nullable', 'email', 'unique:customers,email,' . $customerId],
            'phone' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
        ];
    }
}

