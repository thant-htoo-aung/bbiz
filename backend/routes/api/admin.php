<?php

use App\Http\Controllers\Api\Admin\CarController;
use App\Http\Controllers\Api\Admin\CustomerController;
use App\Http\Controllers\Api\Admin\DriverController;
use App\Http\Controllers\Api\Admin\GateController;
use App\Http\Controllers\Api\Admin\AuditLogController;
use App\Http\Controllers\Api\Admin\CompanyController;
use App\Http\Controllers\Api\Admin\InvoiceController;
use App\Http\Controllers\Api\Admin\ItemController;
use App\Http\Controllers\Api\Admin\TrackingController;
use App\Http\Controllers\Api\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::apiResource('gates', GateController::class)->except(['create', 'edit']);
Route::apiResource('cars', CarController::class)->except(['create', 'edit']);
Route::apiResource('drivers', DriverController::class)->except(['create', 'edit']);
Route::apiResource('customers', CustomerController::class)->except(['create', 'edit']);
Route::apiResource('companies', CompanyController::class)->except(['create', 'edit']);
Route::apiResource('users', UserController::class)->except(['create', 'edit']);
Route::apiResource('invoices', InvoiceController::class)->except(['create', 'edit']);
Route::apiResource('items', ItemController::class)->except(['create', 'edit']);
Route::apiResource('trackings', TrackingController::class)->except(['create', 'edit']);
Route::apiResource('audit-logs', AuditLogController::class)->only(['index', 'show']);
