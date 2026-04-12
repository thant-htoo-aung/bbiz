<?php

namespace App\Http\Resources\V1\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $company = $this->company;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'company_id' => $this->company_id,
            'company_role' => $this->companyRole(),
            'permissions' => $this->companyPermissions(),
            'is_active' => (bool) $this->is_active,
            'company' => $company
                ? [
                    'id' => $company->id,
                    'name' => $company->name,
                ]
                : null,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
