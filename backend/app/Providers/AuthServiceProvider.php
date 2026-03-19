<?php

namespace App\Providers;

use App\Models\Car;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Gate;
use App\Models\Invoice;
use App\Models\Item;
use App\Policies\CarPolicy;
use App\Policies\CustomerPolicy;
use App\Policies\DriverPolicy;
use App\Policies\GatePolicy;
use App\Policies\InvoicePolicy;
use App\Policies\ItemPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Gate::class => GatePolicy::class,
        Car::class => CarPolicy::class,
        Driver::class => DriverPolicy::class,
        Customer::class => CustomerPolicy::class,
        Invoice::class => InvoicePolicy::class,
        Item::class => ItemPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
