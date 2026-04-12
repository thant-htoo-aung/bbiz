<?php

use App\Http\Controllers\Api\Client\AuditLogController;
use App\Http\Controllers\Api\Client\CarController;
use App\Http\Controllers\Api\Client\CompanyController;
use App\Http\Controllers\Api\Client\CustomerController;
use App\Http\Controllers\Api\Client\DriverController;
use App\Http\Controllers\Api\Client\GateController;
use App\Http\Controllers\Api\Client\InvoiceController;
use App\Http\Controllers\Api\Client\ItemController;
use App\Http\Controllers\Api\Client\TrackingController;
use App\Http\Controllers\Api\Client\UserController;
use Illuminate\Support\Facades\Route;

Route::apiResource('gates', GateController::class)->except(['create', 'edit'])->middleware('company-module:gates');
Route::apiResource('cars', CarController::class)->except(['create', 'edit'])->middleware('company-module:cars');
Route::apiResource('drivers', DriverController::class)->except(['create', 'edit'])->middleware('company-module:drivers');
Route::apiResource('customers', CustomerController::class)->except(['create', 'edit'])->middleware('company-module:customers');
Route::apiResource('invoices', InvoiceController::class)->except(['create', 'edit'])->middleware('company-module:invoices');
Route::apiResource('items', ItemController::class)->except(['create', 'edit'])->middleware('company-module:inventory');
Route::apiResource('trackings', TrackingController::class)->except(['create', 'edit'])->middleware('company-module:trackings');
Route::apiResource('users', UserController::class)->except(['create', 'edit'])->middleware('company-module:users');
Route::apiResource('audit-logs', AuditLogController::class)->only(['index', 'show'])->middleware('company-module:audit_logs');
Route::get('company', [CompanyController::class, 'show'])->middleware('company-module:company');
Route::put('company', [CompanyController::class, 'update'])->middleware('company-module:company');
