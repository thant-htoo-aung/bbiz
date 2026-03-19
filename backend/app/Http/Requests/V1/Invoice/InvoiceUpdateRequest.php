<?php

namespace App\Http\Requests\V1\Invoice;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $invoice = $this->route('invoice');

        return $invoice ? ($this->user()?->can('update', $invoice) ?? false) : false;
    }

    public function rules(): array
    {
        $invoice = $this->route('invoice');
        $invoiceId = $invoice?->id;

        return [
            'invoice_number' => ['sometimes', 'string', 'unique:invoices,invoice_number,'.$invoiceId],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'issue_date' => ['sometimes', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:issue_date'],
            'status' => ['sometimes', 'string', 'in:draft,sent,paid,cancelled'],
            'total' => ['sometimes', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ];
    }
}

