<?php

namespace App\Http\Requests\V1\Driver;

use App\Models\Driver;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DriverStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Driver::class) ?? false;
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
            'phone' => ['nullable', 'string'],
            'license_number' => [
                'required',
                'string',
                Rule::unique('drivers', 'license_number')->where('company_id', $companyId),
            ],
            'status' => ['required', 'string'],
        ];
    }
}
