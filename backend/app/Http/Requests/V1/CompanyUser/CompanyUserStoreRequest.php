<?php

namespace App\Http\Requests\V1\CompanyUser;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Support\CompanyModules;

class CompanyUserStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        $role = $this->user()?->companyRole();

        return in_array($role, ['owner', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'company_role' => ['required', 'string', 'in:admin,staff'],
            'is_active' => ['nullable', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(CompanyModules::ALL)],
        ];
    }
}
