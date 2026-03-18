<?php

namespace App\Repositories\Gate;

use App\Models\Gate;
use App\Repositories\Base\BaseRepositoryImpl;

class GateRepositoryImpl extends BaseRepositoryImpl implements GateRepository
{
    public function __construct(Gate $model)
    {
        parent::__construct($model);
    }
}

