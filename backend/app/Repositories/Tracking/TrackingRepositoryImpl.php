<?php

namespace App\Repositories\Tracking;

use App\Models\Tracking;
use App\Repositories\Base\BaseRepositoryImpl;
use Illuminate\Support\Collection;

class TrackingRepositoryImpl extends BaseRepositoryImpl implements TrackingRepository
{
    public function __construct(Tracking $model)
    {
        parent::__construct($model);
    }

    public function all(): Collection
    {
        return $this->model->newQuery()->with(['car', 'driver', 'items'])->latest()->get();
    }
}
