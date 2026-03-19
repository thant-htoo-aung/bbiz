<?php

use App\Http\Controllers\Api\V1\CarController;
use App\Http\Controllers\Api\V1\CustomerController;
use App\Http\Controllers\Api\V1\DriverController;
use App\Http\Controllers\Api\V1\GateController;
use App\Http\Controllers\Api\V1\InvoiceController;
use App\Http\Controllers\Api\V1\ItemController;
use App\Http\Controllers\Api\V1\TrackingController;
use Illuminate\Support\Facades\Route;

Route::apiResource('gates', GateController::class)->except(['create', 'edit']);
Route::apiResource('cars', CarController::class)->except(['create', 'edit']);
Route::apiResource('drivers', DriverController::class)->except(['create', 'edit']);
Route::apiResource('customers', CustomerController::class)->except(['create', 'edit']);
Route::apiResource('invoices', InvoiceController::class)->except(['create', 'edit']);
Route::apiResource('items', ItemController::class)->except(['create', 'edit']);
Route::apiResource('trackings', TrackingController::class)->except(['create', 'edit']);
