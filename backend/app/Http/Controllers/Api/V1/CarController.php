<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Car\CarStoreRequest;
use App\Http\Requests\V1\Car\CarUpdateRequest;
use App\Http\Resources\V1\Car\CarCollection;
use App\Http\Resources\V1\Car\CarResource;
use App\Models\Car;
use App\Services\Car\CarService;

class CarController extends Controller
{
    public function __construct(private readonly CarService $carService)
    {
        $this->authorizeResource(Car::class, 'car');
    }

    public function index(): CarCollection
    {
        return new CarCollection($this->carService->all());
    }

    public function store(CarStoreRequest $request): CarResource
    {
        $car = $this->carService->create($request->validated());

        return new CarResource($car);
    }

    public function show(Car $car): CarResource
    {
        return new CarResource($car);
    }

    public function update(CarUpdateRequest $request, Car $car): CarResource
    {
        $car = $this->carService->update($car, $request->validated());

        return new CarResource($car);
    }

    public function destroy(Car $car)
    {
        $this->carService->delete($car);

        return response()->noContent();
    }
}
