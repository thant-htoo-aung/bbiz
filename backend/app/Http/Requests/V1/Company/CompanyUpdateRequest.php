<?php

namespace App\Http\Requests\V1\Company;

use Illuminate\Foundation\Http\FormRequest;

class CompanyUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $company = $this->route('company');

        return $company ? ($this->user()?->can('update', $company) ?? false) : false;
    }

    public function rules(): array
    {
        $company = $this->route('company');
        $companyId = $company?->id;

        return [
            'name' => ['sometimes', 'string', 'unique:companies,name,'.$companyId],
            'email' => ['nullable', 'email'],
            'phone' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'owner_user_id' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }
}

