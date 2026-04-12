<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Concerns\CompanyScoped;

class Tracking extends Model
{
    use CompanyScoped;

    protected $fillable = [
        'company_id',
        'car_id',
        'driver_id',
        'departure_at',
        'arrival_at',
        'departure_location',
        'arrival_location',
        'status',
    ];

    protected $casts = [
        'departure_at' => 'datetime',
        'arrival_at' => 'datetime',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(Item::class, 'tracking_items')->withPivot('quantity')->withTimestamps();
    }
}
