<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Driver\DriverStoreRequest;
use App\Http\Requests\V1\Driver\DriverUpdateRequest;
use App\Http\Resources\V1\Driver\DriverCollection;
use App\Http\Resources\V1\Driver\DriverResource;
use App\Models\Driver;
use App\Services\Driver\DriverService;

class DriverController extends Controller
{
    public function __construct(private readonly DriverService $driverService)
    {
        $this->authorizeResource(Driver::class, 'driver');
    }

    public function index(): DriverCollection
    {
        return new DriverCollection($this->driverService->all());
    }

    public function store(DriverStoreRequest $request): DriverResource
    {
        $driver = $this->driverService->create($request->validated());

        return new DriverResource($driver);
    }

    public function show(Driver $driver): DriverResource
    {
        return new DriverResource($driver);
    }

    public function update(DriverUpdateRequest $request, Driver $driver): DriverResource
    {
        $driver = $this->driverService->update($driver, $request->validated());

        return new DriverResource($driver);
    }

    public function destroy(Driver $driver)
    {
        $this->driverService->delete($driver);

        return response()->noContent();
    }
}
