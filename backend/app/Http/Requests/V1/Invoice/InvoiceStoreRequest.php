<?php

namespace App\Http\Requests\V1\Invoice;

use App\Models\Invoice;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InvoiceStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Invoice::class) ?? false;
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
            'invoice_number' => [
                'required',
                'string',
                Rule::unique('invoices', 'invoice_number')->where('company_id', $companyId),
            ],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:issue_date'],
            'status' => ['required', 'string', 'in:draft,sent,paid,cancelled'],
            'total' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
