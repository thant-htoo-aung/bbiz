<?php

namespace App\Models;

use App\Models\Concerns\CompanyScoped;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Item extends Model
{
    use CompanyScoped;

    protected $fillable = ['company_id', 'name', 'description', 'quantity', 'unit'];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
