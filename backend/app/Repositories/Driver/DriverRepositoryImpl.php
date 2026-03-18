<?php

namespace App\Repositories\Driver;

use App\Models\Driver;
use App\Repositories\Base\BaseRepositoryImpl;

class DriverRepositoryImpl extends BaseRepositoryImpl implements DriverRepository
{
    public function __construct(Driver $model)
    {
        parent::__construct($model);
    }
}

