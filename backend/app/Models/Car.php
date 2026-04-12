<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\CompanyScoped;

class Car extends Model
{
    use CompanyScoped;

    protected $fillable = ['company_id', 'plate_number', 'model', 'type', 'color', 'status'];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
