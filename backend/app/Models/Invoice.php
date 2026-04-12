<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\CompanyScoped;

class Invoice extends Model
{
    use CompanyScoped;

    protected $fillable = ['company_id', 'invoice_number', 'customer_id', 'issue_date', 'due_date', 'status', 'total', 'notes'];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
