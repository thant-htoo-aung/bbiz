<?php

namespace App\Repositories\Customer;

use App\Models\Customer;
use App\Repositories\Base\BaseRepositoryImpl;

class CustomerRepositoryImpl extends BaseRepositoryImpl implements CustomerRepository
{
    public function __construct(Customer $model)
    {
        parent::__construct($model);
    }
}

