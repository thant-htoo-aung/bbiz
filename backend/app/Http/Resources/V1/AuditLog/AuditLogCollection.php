<?php

namespace App\Http\Resources\V1\AuditLog;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class AuditLogCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        $meta = null;
        if ($this->resource instanceof LengthAwarePaginator) {
            $meta = [
                'current_page' => $this->resource->currentPage(),
                'last_page' => $this->resource->lastPage(),
                'per_page' => $this->resource->perPage(),
                'total' => $this->resource->total(),
            ];
        }

        return [
            'data' => AuditLogResource::collection($this->collection),
            'meta' => $meta,
        ];
    }
}

