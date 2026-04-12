<?php

namespace App\Http\Requests\V1\Company;

use App\Models\Company;
use Illuminate\Foundation\Http\FormRequest;

class ClientCompanyUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $companyId = $this->user()?->company_id;
        if (! $companyId) {
            return false;
        }

        $company = Company::query()->find($companyId);

        return $company ? ($this->user()?->can('update', $company) ?? false) : false;
    }

    public function rules(): array
    {
        $companyId = $this->user()?->company_id;

        return [
            'name' => ['sometimes', 'string', 'unique:companies,name,'.$companyId],
            'email' => ['nullable', 'email'],
            'phone' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
        ];
    }
}

