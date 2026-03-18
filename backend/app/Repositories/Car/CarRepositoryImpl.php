<?php

namespace App\Repositories\Car;

use App\Models\Car;
use App\Repositories\Base\BaseRepositoryImpl;

class CarRepositoryImpl extends BaseRepositoryImpl implements CarRepository
{
    public function __construct(Car $model)
    {
        parent::__construct($model);
    }
}

