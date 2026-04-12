<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    public function before(User $user): ?bool
    {
        return $user->role === 'System Admin' ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Company $company): bool
    {
        return $user->role === 'System User' && (int) $user->company_id === (int) $company->id;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Company $company): bool
    {
        return $user->role === 'System User' && (int) $user->company_id === (int) $company->id;
    }

    public function delete(User $user, Company $company): bool
    {
        return false;
    }
}

