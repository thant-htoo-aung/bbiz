<?php

namespace App\Providers;

use App\Models\Car;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Gate;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\Item;
use App\Models\Tracking;
use App\Models\User;
use App\Models\AuditLog;
use App\Policies\AuditLogPolicy;
use App\Policies\CarPolicy;
use App\Policies\CustomerPolicy;
use App\Policies\DriverPolicy;
use App\Policies\GatePolicy;
use App\Policies\CompanyPolicy;
use App\Policies\InvoicePolicy;
use App\Policies\ItemPolicy;
use App\Policies\TrackingPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Gate::class => GatePolicy::class,
        Car::class => CarPolicy::class,
        Driver::class => DriverPolicy::class,
        Customer::class => CustomerPolicy::class,
        Company::class => CompanyPolicy::class,
        Invoice::class => InvoicePolicy::class,
        Item::class => ItemPolicy::class,
        Tracking::class => TrackingPolicy::class,
        User::class => UserPolicy::class,
        AuditLog::class => AuditLogPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
