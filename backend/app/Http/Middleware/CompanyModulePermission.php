<?php

namespace App\Http\Middleware;

use App\Models\CompanyUser;
use App\Support\CompanyModules;
use Closure;
use Illuminate\Http\Request;

class CompanyModulePermission
{
    public function handle(Request $request, Closure $next, string $module)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        if ($user->role !== 'System User') {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $companyRole = $user->companyRole();
        if (in_array($companyRole, ['owner', 'admin'], true)) {
            return $next($request);
        }

        if (! $user->company_id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $row = CompanyUser::query()
            ->where('company_id', $user->company_id)
            ->where('user_id', $user->id)
            ->first();

        $permissions = $row?->permissions;
        if (! is_array($permissions)) {
            $permissions = CompanyModules::normalize(null, $companyRole);
        }

        if (! in_array($module, $permissions, true)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return $next($request);
    }
}
