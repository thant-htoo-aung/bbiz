<?php

namespace App\Http\Requests\V1\CompanyUser;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Support\CompanyModules;

class CompanyUserUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $role = $this->user()?->companyRole();

        return in_array($role, ['owner', 'admin'], true);
    }

    public function rules(): array
    {
        $user = $this->route('user');
        $userId = $user?->id;

        return [
            'name' => ['sometimes', 'string'],
            'email' => ['sometimes', 'email', 'unique:users,email,'.$userId],
            'password' => ['nullable', 'string', 'min:8'],
            'company_role' => ['sometimes', 'string', 'in:admin,staff'],
            'is_active' => ['nullable', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(CompanyModules::ALL)],
        ];
    }
}
