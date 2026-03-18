<?php

namespace App\Http\Resources\V1\Item;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ItemCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => ItemResource::collection($this->collection),
        ];
    }
}

