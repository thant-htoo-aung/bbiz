<?php

namespace App\Policies;

use App\Models\Item;
use App\Models\User;

class ItemPolicy
{
    public function before(User $user): ?bool
    {
        return in_array($user->role, ['System User', 'System Admin'], true) ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Item $item): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Item $item): bool
    {
        return false;
    }

    public function delete(User $user, Item $item): bool
    {
        return false;
    }
}
