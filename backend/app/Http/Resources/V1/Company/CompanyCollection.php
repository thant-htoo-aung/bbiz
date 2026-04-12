<?php

namespace App\Http\Resources\V1\Company;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CompanyCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => CompanyResource::collection($this->collection),
        ];
    }
}

