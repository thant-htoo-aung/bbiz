<?php

namespace App\Repositories\Company;

use App\Models\Company;
use App\Repositories\Base\BaseRepositoryImpl;
use Illuminate\Support\Collection;

class CompanyRepositoryImpl extends BaseRepositoryImpl implements CompanyRepository
{
    public function __construct(Company $model)
    {
        parent::__construct($model);
    }

    public function all(): Collection
    {
        return $this->model->newQuery()->latest()->get();
    }
}

