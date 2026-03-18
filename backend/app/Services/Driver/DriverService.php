<?php

namespace App\Services\Driver;

use App\Models\Driver;
use App\Repositories\Driver\DriverRepository;
use Illuminate\Support\Collection;

class DriverService
{
    public function __construct(private readonly DriverRepository $driverRepository)
    {
    }

    public function all(): Collection
    {
        return $this->driverRepository->all();
    }

    public function create(array $data): Driver
    {
        return $this->driverRepository->create($data);
    }

    public function update(Driver $driver, array $data): Driver
    {
        return $this->driverRepository->update($driver, $data);
    }

    public function delete(Driver $driver): void
    {
        $this->driverRepository->delete($driver);
    }
}

