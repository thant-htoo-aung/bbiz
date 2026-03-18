<?php

namespace App\Http\Resources\V1\Gate;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class GateCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => GateResource::collection($this->collection),
        ];
    }
}

