<?php

namespace App\Http\Resources\V1\Tracking;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TrackingCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => TrackingResource::collection($this->collection),
        ];
    }
}
