<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function before(User $user): ?bool
    {
        return $user->role === 'System Admin' ? true : null;
    }

    public function viewAny(User $user): bool
    {
        if ($user->role !== 'System User' || ! $user->company_id) {
            return false;
        }

        return in_array($user->companyRole(), ['owner', 'admin'], true);
    }

    public function view(User $user, User $model): bool
    {
        if ($user->role !== 'System User' || ! $user->company_id) {
            return false;
        }

        return in_array($user->companyRole(), ['owner', 'admin'], true)
            && (int) $model->company_id === (int) $user->company_id
            && $model->role !== 'System Admin';
    }

    public function create(User $user): bool
    {
        if ($user->role !== 'System User' || ! $user->company_id) {
            return false;
        }

        return in_array($user->companyRole(), ['owner', 'admin'], true);
    }

    public function update(User $user, User $model): bool
    {
        if ($user->role !== 'System User' || ! $user->company_id) {
            return false;
        }

        return in_array($user->companyRole(), ['owner', 'admin'], true)
            && (int) $model->company_id === (int) $user->company_id
            && $model->role !== 'System Admin';
    }

    public function delete(User $user, User $model): bool
    {
        if ($user->role !== 'System User' || ! $user->company_id) {
            return false;
        }

        return in_array($user->companyRole(), ['owner', 'admin'], true)
            && (int) $model->company_id === (int) $user->company_id
            && $model->role !== 'System Admin'
            && $model->id !== $user->id;
    }
}

