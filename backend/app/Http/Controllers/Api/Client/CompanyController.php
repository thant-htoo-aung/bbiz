<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Company\ClientCompanyUpdateRequest;
use App\Http\Resources\V1\Company\CompanyResource;
use App\Models\Company;
use App\Services\Audit\AuditService;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function __construct(private readonly AuditService $auditService) {}

    public function show(Request $request): CompanyResource
    {
        $company = Company::query()->with('owner')->findOrFail($request->user()->company_id);
        $this->authorize('view', $company);

        return new CompanyResource($company);
    }

    public function update(ClientCompanyUpdateRequest $request): CompanyResource
    {
        $company = Company::query()->with('owner')->findOrFail($request->user()->company_id);
        $this->authorize('update', $company);

        $old = $company->toArray();
        $company->update($request->validated());

        $this->auditService->log($request, 'company.updated_by_client', $company, $old, $company->fresh()->toArray(), $company->id);

        return new CompanyResource($company->refresh()->load('owner'));
    }
}
