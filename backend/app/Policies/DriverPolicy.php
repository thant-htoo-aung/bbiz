<?php

namespace App\Policies;

use App\Models\Driver;
use App\Models\User;

class DriverPolicy
{
    public function before(User $user): ?bool
    {
        return in_array($user->role, ['System User', 'System Admin'], true) ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Driver $driver): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Driver $driver): bool
    {
        return false;
    }

    public function delete(User $user, Driver $driver): bool
    {
        return false;
    }
}
