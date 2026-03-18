<?php

namespace App\Http\Resources\V1\Car;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CarCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => CarResource::collection($this->collection),
        ];
    }
}

