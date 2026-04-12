<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Company\CompanyStoreRequest;
use App\Http\Requests\V1\Company\CompanyUpdateRequest;
use App\Http\Resources\V1\Company\CompanyCollection;
use App\Http\Resources\V1\Company\CompanyResource;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\User;
use App\Services\Audit\AuditService;
use App\Services\Company\CompanyService;

class CompanyController extends Controller
{
    public function __construct(private readonly CompanyService $companyService, private readonly AuditService $auditService)
    {
        $this->authorizeResource(Company::class, 'company');
    }

    public function index(): CompanyCollection
    {
        return new CompanyCollection(Company::query()->with('owner')->latest()->get());
    }

    public function store(CompanyStoreRequest $request): CompanyResource
    {
        $data = $request->validated();

        $ownerUserId = $data['owner_user_id'] ?? null;
        $ownerPayload = $data['owner'] ?? null;

        unset($data['owner_user_id'], $data['owner']);

        $company = $this->companyService->create($data);

        $owner = null;
        if ($ownerUserId) {
            $owner = User::query()->find($ownerUserId);
        } elseif ($ownerPayload) {
            $owner = User::query()->create([
                'name' => $ownerPayload['name'],
                'email' => $ownerPayload['email'],
                'password' => $ownerPayload['password'],
                'role' => 'System User',
                'company_id' => $company->id,
                'is_active' => true,
            ]);
        }

        if ($owner) {
            $owner->update([
                'role' => 'System User',
                'company_id' => $company->id,
                'is_active' => true,
            ]);

            CompanyUser::query()->updateOrCreate(
                ['company_id' => $company->id, 'user_id' => $owner->id],
                ['role' => 'owner', 'is_active' => true]
            );

            $company->update(['owner_user_id' => $owner->id]);
        }

        $this->auditService->log(
            $request,
            'company.created',
            $company,
            [],
            $company->fresh()->toArray(),
            $company->id
        );

        return new CompanyResource($company->load('owner'));
    }

    public function show(Company $company): CompanyResource
    {
        return new CompanyResource($company->load('owner'));
    }

    public function update(CompanyUpdateRequest $request, Company $company): CompanyResource
    {
        $old = $company->toArray();
        $data = $request->validated();

        if (array_key_exists('owner_user_id', $data) && $data['owner_user_id']) {
            $owner = User::query()->find($data['owner_user_id']);
            if ($owner) {
                $owner->update([
                    'role' => 'System User',
                    'company_id' => $company->id,
                    'is_active' => true,
                ]);

                CompanyUser::query()->updateOrCreate(
                    ['company_id' => $company->id, 'user_id' => $owner->id],
                    ['role' => 'owner', 'is_active' => true]
                );
            }
        }

        $company = $this->companyService->update($company, $data);

        $this->auditService->log(
            $request,
            'company.updated',
            $company,
            $old,
            $company->fresh()->toArray(),
            $company->id
        );

        return new CompanyResource($company->load('owner'));
    }

    public function destroy(Company $company)
    {
        $old = $company->toArray();
        $this->companyService->delete($company);

        $this->auditService->log(request(), 'company.deleted', null, $old, [], $company->id);

        return response()->noContent();
    }
}
