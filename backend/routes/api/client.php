<?php

use App\Http\Controllers\Api\Client\CarController;
use App\Http\Controllers\Api\Client\CustomerController;
use App\Http\Controllers\Api\Client\DriverController;
use App\Http\Controllers\Api\Client\GateController;
use App\Http\Controllers\Api\Client\InvoiceController;
use App\Http\Controllers\Api\Client\ItemController;
use App\Http\Controllers\Api\Client\TrackingController;
use Illuminate\Support\Facades\Route;

Route::apiResource('gates', GateController::class)->except(['create', 'edit']);
Route::apiResource('cars', CarController::class)->except(['create', 'edit']);
Route::apiResource('drivers', DriverController::class)->except(['create', 'edit']);
Route::apiResource('customers', CustomerController::class)->except(['create', 'edit']);
Route::apiResource('invoices', InvoiceController::class)->except(['create', 'edit']);
Route::apiResource('items', ItemController::class)->except(['create', 'edit']);
Route::apiResource('trackings', TrackingController::class)->except(['create', 'edit']);
