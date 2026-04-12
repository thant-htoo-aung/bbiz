<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\User\UserStoreRequest;
use App\Http\Requests\V1\User\UserUpdateRequest;
use App\Http\Resources\V1\User\UserCollection;
use App\Http\Resources\V1\User\UserResource;
use App\Models\User;
use App\Services\Audit\AuditService;
use App\Services\User\UserService;
use Illuminate\Support\Arr;

class UserController extends Controller
{
    public function __construct(private readonly UserService $userService, private readonly AuditService $auditService)
    {
        $this->authorizeResource(User::class, 'user');
    }

    public function index(): UserCollection
    {
        return new UserCollection($this->userService->all());
    }

    public function store(UserStoreRequest $request): UserResource
    {
        $user = $this->userService->create($request->validated());

        $this->auditService->log($request, 'user.created', $user, [], $user->fresh()->toArray(), $user->company_id);

        return new UserResource($user->load('company'));
    }

    public function show(User $user): UserResource
    {
        return new UserResource($user->load('company'));
    }

    public function update(UserUpdateRequest $request, User $user): UserResource
    {
        $old = $user->toArray();
        $data = $request->validated();
        if (array_key_exists('password', $data) && empty($data['password'])) {
            $data = Arr::except($data, ['password']);
        }

        $user = $this->userService->update($user, $data);

        $this->auditService->log($request, 'user.updated', $user, $old, $user->fresh()->toArray(), $user->company_id);

        return new UserResource($user->load('company'));
    }

    public function destroy(User $user)
    {
        $old = $user->toArray();
        $this->userService->delete($user);

        $this->auditService->log(request(), 'user.deleted', null, $old, [], $user->company_id);

        return response()->noContent();
    }
}
