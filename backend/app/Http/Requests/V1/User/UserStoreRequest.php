<?php

namespace App\Http\Requests\V1\User;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class UserStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', User::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'string', 'in:System Admin,System User'],
            'company_id' => ['nullable', 'integer', 'exists:companies,id'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}

