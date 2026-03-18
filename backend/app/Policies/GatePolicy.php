<?php

namespace App\Policies;

use App\Models\Gate;
use App\Models\User;

class GatePolicy
{
    public function before(User $user): ?bool
    {
        return in_array($user->role, ['System User', 'System Admin'], true) ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Gate $gate): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Gate $gate): bool
    {
        return false;
    }

    public function delete(User $user, Gate $gate): bool
    {
        return false;
    }
}
