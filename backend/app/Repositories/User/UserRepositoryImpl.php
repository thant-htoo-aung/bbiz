<?php

namespace App\Repositories\User;

use App\Models\User;
use App\Repositories\Base\BaseRepositoryImpl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class UserRepositoryImpl extends BaseRepositoryImpl implements UserRepository
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function all(): Collection
    {
        return $this->model->newQuery()->with('company')->latest()->get();
    }

    public function find(int $id): ?Model
    {
        return $this->model->newQuery()->with('company')->find($id);
    }
}

