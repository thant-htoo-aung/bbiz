<?php

namespace App\Http\Resources\V1\AuditLog;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuditLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $actor = $this->actor;
        $company = $this->company;

        return [
            'id' => $this->id,
            'action' => $this->action,
            'company_id' => $this->company_id,
            'actor_user_id' => $this->actor_user_id,
            'auditable_type' => $this->auditable_type,
            'auditable_id' => $this->auditable_id,
            'old_values' => $this->old_values,
            'new_values' => $this->new_values,
            'ip' => $this->ip,
            'user_agent' => $this->user_agent,
            'created_at' => $this->created_at,
            'actor' => $actor
                ? [
                    'id' => $actor->id,
                    'name' => $actor->name,
                    'email' => $actor->email,
                ]
                : null,
            'company' => $company
                ? [
                    'id' => $company->id,
                    'name' => $company->name,
                ]
                : null,
        ];
    }
}

