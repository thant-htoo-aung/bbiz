<?php

namespace App\Services\Gate;

use App\Models\Gate;
use App\Repositories\Gate\GateRepository;
use Illuminate\Support\Collection;

class GateService
{
    public function __construct(private readonly GateRepository $gateRepository)
    {
    }

    public function all(): Collection
    {
        return $this->gateRepository->all();
    }

    public function create(array $data): Gate
    {
        return $this->gateRepository->create($data);
    }

    public function update(Gate $gate, array $data): Gate
    {
        return $this->gateRepository->update($gate, $data);
    }

    public function delete(Gate $gate): void
    {
        $this->gateRepository->delete($gate);
    }
}

