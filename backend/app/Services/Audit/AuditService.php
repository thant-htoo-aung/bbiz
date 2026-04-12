<?php

namespace App\Services\Audit;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AuditService
{
    public function log(Request $request, string $action, ?Model $auditable = null, array $oldValues = [], array $newValues = [], ?int $companyId = null): void
    {
        $user = $request->user();

        AuditLog::query()->create([
            'actor_user_id' => $user?->id,
            'company_id' => $companyId ?? $user?->company_id,
            'action' => $action,
            'auditable_type' => $auditable ? get_class($auditable) : null,
            'auditable_id' => $auditable?->getKey(),
            'old_values' => $oldValues ?: null,
            'new_values' => $newValues ?: null,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);
    }
}

