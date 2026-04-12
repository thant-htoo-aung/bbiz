<?php

namespace App\Services\Company;

use App\Models\Company;
use App\Repositories\Company\CompanyRepository;
use Illuminate\Support\Collection;

class CompanyService
{
    public function __construct(private readonly CompanyRepository $companyRepository) {}

    public function all(): Collection
    {
        return $this->companyRepository->all();
    }

    public function create(array $data): Company
    {
        return $this->companyRepository->create($data);
    }

    public function update(Company $company, array $data): Company
    {
        return $this->companyRepository->update($company, $data);
    }

    public function delete(Company $company): void
    {
        $this->companyRepository->delete($company);
    }
}

