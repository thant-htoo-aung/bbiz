<?php

namespace App\Services\Car;

use App\Models\Car;
use App\Repositories\Car\CarRepository;
use Illuminate\Support\Collection;

class CarService
{
    public function __construct(private readonly CarRepository $carRepository)
    {
    }

    public function all(): Collection
    {
        return $this->carRepository->all();
    }

    public function create(array $data): Car
    {
        return $this->carRepository->create($data);
    }

    public function update(Car $car, array $data): Car
    {
        return $this->carRepository->update($car, $data);
    }

    public function delete(Car $car): void
    {
        $this->carRepository->delete($car);
    }
}

