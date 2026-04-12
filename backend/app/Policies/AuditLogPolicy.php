<?php

namespace App\Policies;

use App\Models\AuditLog;
use App\Models\User;

class AuditLogPolicy
{
    public function before(User $user): ?bool
    {
        if ($user->role === 'System Admin') {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->role === 'System User';
    }

    public function view(User $user, AuditLog $auditLog): bool
    {
        if ($user->role !== 'System User') {
            return false;
        }

        if (! $user->company_id) {
            return false;
        }

        return (int) $auditLog->company_id === (int) $user->company_id;
    }
}

