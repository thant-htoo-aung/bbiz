<?php

namespace App\Http\Requests\V1\Company;

use App\Models\Company;
use Illuminate\Foundation\Http\FormRequest;

class CompanyStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Company::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'unique:companies,name'],
            'email' => ['nullable', 'email'],
            'phone' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'owner_user_id' => ['nullable', 'integer', 'exists:users,id', 'required_without:owner'],
            'owner' => ['nullable', 'array', 'required_without:owner_user_id'],
            'owner.name' => ['required_with:owner', 'string'],
            'owner.email' => ['required_with:owner', 'email', 'unique:users,email'],
            'owner.password' => ['required_with:owner', 'string', 'min:8'],
        ];
    }
}

