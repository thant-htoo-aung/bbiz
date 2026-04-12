<?php

namespace App\Http\Requests\V1\Customer;

use App\Models\Customer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Customer::class) ?? false;
    }

    public function rules(): array
    {
        $user = $this->user();
        $companyId = $this->input('company_id') ?? $user?->company_id;

        return [
            'company_id' => [
                $user?->role === 'System Admin' ? 'required' : 'nullable',
                'integer',
                'exists:companies,id',
            ],
            'name' => ['required', 'string'],
            'email' => [
                'nullable',
                'email',
                Rule::unique('customers', 'email')->where('company_id', $companyId),
            ],
            'phone' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
        ];
    }
}
