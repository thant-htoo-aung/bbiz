<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Tracking\TrackingStoreRequest;
use App\Http\Requests\V1\Tracking\TrackingUpdateRequest;
use App\Http\Resources\V1\Tracking\TrackingCollection;
use App\Http\Resources\V1\Tracking\TrackingResource;
use App\Models\Tracking;
use App\Services\Tracking\TrackingService;

class TrackingController extends Controller
{
    public function __construct(private readonly TrackingService $trackingService)
    {
        $this->authorizeResource(Tracking::class, 'tracking');
    }

    public function index(): TrackingCollection
    {
        return new TrackingCollection($this->trackingService->all());
    }

    public function store(TrackingStoreRequest $request): TrackingResource
    {
        $tracking = $this->trackingService->create($request->validated());

        return new TrackingResource($tracking);
    }

    public function show(Tracking $tracking): TrackingResource
    {
        return new TrackingResource($tracking->load(['car', 'driver', 'items']));
    }

    public function update(TrackingUpdateRequest $request, Tracking $tracking): TrackingResource
    {
        $tracking = $this->trackingService->update($tracking, $request->validated());

        return new TrackingResource($tracking);
    }

    public function destroy(Tracking $tracking)
    {
        $this->trackingService->delete($tracking);

        return response()->noContent();
    }
}
