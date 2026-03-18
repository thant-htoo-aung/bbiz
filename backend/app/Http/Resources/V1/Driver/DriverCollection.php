<?php

namespace App\Http\Resources\V1\Driver;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class DriverCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => DriverResource::collection($this->collection),
        ];
    }
}

