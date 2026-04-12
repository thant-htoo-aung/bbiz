<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\AuditLog\AuditLogCollection;
use App\Http\Resources\V1\AuditLog\AuditLogResource;
use App\Models\AuditLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(AuditLog::class, 'audit_log');
    }

    public function index(Request $request): AuditLogCollection
    {
        $user = $request->user();

        $query = AuditLog::query()
            ->with(['actor', 'company'])
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if ($user && $user->role === 'System User') {
            $query->where('company_id', $user->company_id);
        }

        if ($user && $user->role === 'System Admin' && $request->filled('company_id')) {
            $query->where('company_id', (int) $request->input('company_id'));
        }

        if ($request->filled('action')) {
            $query->where('action', (string) $request->input('action'));
        }

        if ($request->filled('actor_user_id')) {
            $query->where('actor_user_id', (int) $request->input('actor_user_id'));
        }

        if ($request->filled('auditable_type')) {
            $query->where('auditable_type', (string) $request->input('auditable_type'));
        }

        if ($request->filled('auditable_id')) {
            $query->where('auditable_id', (int) $request->input('auditable_id'));
        }

        if ($request->filled('from')) {
            $query->where('created_at', '>=', Carbon::parse((string) $request->input('from'))->startOfDay());
        }

        if ($request->filled('to')) {
            $query->where('created_at', '<=', Carbon::parse((string) $request->input('to'))->endOfDay());
        }

        $perPage = (int) $request->input('per_page', 50);
        if ($perPage < 1) {
            $perPage = 1;
        }
        if ($perPage > 100) {
            $perPage = 100;
        }

        return new AuditLogCollection($query->paginate($perPage));
    }

    public function show(AuditLog $audit_log): AuditLogResource
    {
        return new AuditLogResource($audit_log->load(['actor', 'company']));
    }
}

