<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Gate\GateStoreRequest;
use App\Http\Requests\V1\Gate\GateUpdateRequest;
use App\Http\Resources\V1\Gate\GateCollection;
use App\Http\Resources\V1\Gate\GateResource;
use App\Models\Gate;
use App\Services\Gate\GateService;

class GateController extends Controller
{
    public function __construct(private readonly GateService $gateService)
    {
        $this->authorizeResource(Gate::class, 'gate');
    }

    public function index(): GateCollection
    {
        return new GateCollection($this->gateService->all());
    }

    public function store(GateStoreRequest $request): GateResource
    {
        $gate = $this->gateService->create($request->validated());

        return new GateResource($gate);
    }

    public function show(Gate $gate): GateResource
    {
        return new GateResource($gate);
    }

    public function update(GateUpdateRequest $request, Gate $gate): GateResource
    {
        $gate = $this->gateService->update($gate, $request->validated());

        return new GateResource($gate);
    }

    public function destroy(Gate $gate)
    {
        $this->gateService->delete($gate);

        return response()->noContent();
    }
}
