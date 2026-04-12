<?php

namespace App\Http\Requests\V1\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
        $companyId = $customer?->company_id ?? $this->user()?->company_id;

        return [
            'name' => ['sometimes', 'string'],
            'email' => [
                'nullable',
                'email',
                Rule::unique('customers', 'email')->ignore($customerId)->where('company_id', $companyId),
            ],
            'phone' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
        ];
    }
}
