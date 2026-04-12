<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\CompanyUser\CompanyUserStoreRequest;
use App\Http\Requests\V1\CompanyUser\CompanyUserUpdateRequest;
use App\Http\Resources\V1\User\UserCollection;
use App\Http\Resources\V1\User\UserResource;
use App\Models\CompanyUser;
use App\Models\User;
use App\Services\Audit\AuditService;
use App\Support\CompanyModules;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class UserController extends Controller
{
    public function __construct(private readonly AuditService $auditService) {}

    public function index(Request $request): UserCollection
    {
        $this->authorize('viewAny', User::class);

        $users = User::query()
            ->where('company_id', $request->user()->company_id)
            ->where('role', 'System User')
            ->with('company')
            ->latest()
            ->get();

        return new UserCollection($users);
    }

    public function store(CompanyUserStoreRequest $request): UserResource
    {
        $companyId = $request->user()->company_id;
        $data = $request->validated();
        $permissions = CompanyModules::normalize($data['permissions'] ?? null, $data['company_role'] ?? null);

        $user = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'System User',
            'company_id' => $companyId,
            'is_active' => array_key_exists('is_active', $data) ? (bool) $data['is_active'] : true,
        ]);

        CompanyUser::query()->updateOrCreate(
            ['company_id' => $companyId, 'user_id' => $user->id],
            [
                'role' => $data['company_role'],
                'is_active' => array_key_exists('is_active', $data) ? (bool) $data['is_active'] : true,
                'permissions' => $permissions,
            ]
        );

        $this->auditService->log($request, 'company_user.created', $user, [], $user->fresh()->toArray(), $companyId);
        $this->auditService->log(
            $request,
            'company_user.permissions_updated',
            $user,
            ['permissions' => []],
            ['permissions' => $permissions],
            $companyId
        );

        return new UserResource($user->load('company'));
    }

    public function show(Request $request, User $user): UserResource
    {
        $this->authorize('view', $user);

        return new UserResource($user->load('company'));
    }

    public function update(CompanyUserUpdateRequest $request, User $user): UserResource
    {
        $this->authorize('update', $user);

        $old = $user->toArray();
        $data = $request->validated();
        if (array_key_exists('password', $data) && empty($data['password'])) {
            $data = Arr::except($data, ['password']);
        }

        $companyRole = $data['company_role'] ?? null;
        $memberActive = array_key_exists('is_active', $data) ? (bool) $data['is_active'] : null;
        $permissionsInput = array_key_exists('permissions', $data) ? $data['permissions'] : null;
        $data = Arr::except($data, ['company_role', 'permissions']);

        if ($memberActive !== null) {
            $data['is_active'] = $memberActive;
        }

        $user->update($data);

        if ($companyRole !== null || $memberActive !== null || $permissionsInput !== null) {
            $companyId = $request->user()->company_id;
            $existing = CompanyUser::query()
                ->where('company_id', $companyId)
                ->where('user_id', $user->id)
                ->first();
            $oldPermissions = $existing?->permissions;
            $oldPermissions = is_array($oldPermissions) ? $oldPermissions : [];

            $update = [];
            if ($companyRole !== null) {
                $update['role'] = $companyRole;
            }
            if ($memberActive !== null) {
                $update['is_active'] = $memberActive;
            }
            if ($permissionsInput !== null) {
                $update['permissions'] = CompanyModules::normalize($permissionsInput, $companyRole ?? $existing?->role);
            }

            $updated = CompanyUser::query()->updateOrCreate(
                ['company_id' => $companyId, 'user_id' => $user->id],
                $update
            );

            $newPermissions = is_array($updated->permissions) ? $updated->permissions : [];
            sort($oldPermissions);
            sort($newPermissions);
            if ($oldPermissions !== $newPermissions) {
                $this->auditService->log(
                    $request,
                    'company_user.permissions_updated',
                    $user,
                    ['permissions' => $oldPermissions],
                    ['permissions' => $newPermissions],
                    $companyId
                );
            }
        }

        $this->auditService->log($request, 'company_user.updated', $user, $old, $user->fresh()->toArray(), $request->user()->company_id);

        return new UserResource($user->load('company'));
    }

    public function destroy(Request $request, User $user)
    {
        $this->authorize('delete', $user);

        $old = $user->toArray();
        $user->update(['is_active' => false]);
        CompanyUser::query()
            ->where('company_id', $request->user()->company_id)
            ->where('user_id', $user->id)
            ->update(['is_active' => false]);

        $this->auditService->log($request, 'company_user.deactivated', $user, $old, $user->fresh()->toArray(), $request->user()->company_id);

        return response()->noContent();
    }
}
