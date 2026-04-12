<?php

namespace App\Http\Middleware;

use App\Models\Company;
use Closure;
use Illuminate\Http\Request;

class SystemUser
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user || $user->role !== 'System User') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if (! $user->is_active) {
            return response()->json(['message' => 'User is inactive'], 403);
        }

        if (! $user->company_id) {
            return response()->json(['message' => 'Company not assigned'], 403);
        }

        $company = Company::query()->find($user->company_id);
        if (! $company || ! $company->is_active) {
            return response()->json(['message' => 'Company is inactive'], 403);
        }

        return $next($request);
    }
}

