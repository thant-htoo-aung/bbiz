<?php

namespace App\Providers;

use App\Repositories\Car\CarRepository;
use App\Repositories\Car\CarRepositoryImpl;
use App\Repositories\Company\CompanyRepository;
use App\Repositories\Company\CompanyRepositoryImpl;
use App\Repositories\Customer\CustomerRepository;
use App\Repositories\Customer\CustomerRepositoryImpl;
use App\Repositories\Driver\DriverRepository;
use App\Repositories\Driver\DriverRepositoryImpl;
use App\Repositories\Gate\GateRepository;
use App\Repositories\Gate\GateRepositoryImpl;
use App\Repositories\Invoice\InvoiceRepository;
use App\Repositories\Invoice\InvoiceRepositoryImpl;
use App\Repositories\Item\ItemRepository;
use App\Repositories\Item\ItemRepositoryImpl;
use App\Repositories\Tracking\TrackingRepository;
use App\Repositories\Tracking\TrackingRepositoryImpl;
use App\Repositories\User\UserRepository;
use App\Repositories\User\UserRepositoryImpl;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(GateRepository::class, GateRepositoryImpl::class);
        $this->app->bind(CarRepository::class, CarRepositoryImpl::class);
        $this->app->bind(DriverRepository::class, DriverRepositoryImpl::class);
        $this->app->bind(CustomerRepository::class, CustomerRepositoryImpl::class);
        $this->app->bind(CompanyRepository::class, CompanyRepositoryImpl::class);
        $this->app->bind(InvoiceRepository::class, InvoiceRepositoryImpl::class);
        $this->app->bind(ItemRepository::class, ItemRepositoryImpl::class);
        $this->app->bind(TrackingRepository::class, TrackingRepositoryImpl::class);
        $this->app->bind(UserRepository::class, UserRepositoryImpl::class);
    }
}
