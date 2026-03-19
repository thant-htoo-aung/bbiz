<?php

namespace App\Repositories\Invoice;

use App\Models\Invoice;
use App\Repositories\Base\BaseRepositoryImpl;

class InvoiceRepositoryImpl extends BaseRepositoryImpl implements InvoiceRepository
{
    public function __construct(Invoice $model)
    {
        parent::__construct($model);
    }
}

