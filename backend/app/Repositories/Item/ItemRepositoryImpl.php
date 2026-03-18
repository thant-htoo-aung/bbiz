<?php

namespace App\Repositories\Item;

use App\Models\Item;
use App\Repositories\Base\BaseRepositoryImpl;

class ItemRepositoryImpl extends BaseRepositoryImpl implements ItemRepository
{
    public function __construct(Item $model)
    {
        parent::__construct($model);
    }
}

