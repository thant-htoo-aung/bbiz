<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\CompanyScoped;

class Customer extends Model
{
    use CompanyScoped;

    protected $fillable = ['company_id', 'name', 'email', 'phone', 'address'];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
