<?php

namespace App\Http\Requests\V1\Car;

use App\Models\Car;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CarStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Car::class) ?? false;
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
            'plate_number' => [
                'required',
                'string',
                Rule::unique('cars', 'plate_number')->where('company_id', $companyId),
            ],
            'model' => ['required', 'string'],
            'type' => ['nullable', 'string'],
            'color' => ['nullable', 'string'],
            'status' => ['required', 'string'],
        ];
    }
}
