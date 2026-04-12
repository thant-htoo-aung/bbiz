<?php

namespace App\Models\Concerns;

use App\Models\Company;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait CompanyScoped
{
    protected static function bootCompanyScoped(): void
    {
        static::addGlobalScope('company', function (Builder $builder) {
            if (app()->runningInConsole()) {
                return;
            }

            $user = Auth::user();
            if (! $user) {
                return;
            }

            if ($user->role === 'System Admin') {
                return;
            }

            if (! $user->company_id) {
                return;
            }

            $builder->where($builder->getModel()->getTable().'.company_id', $user->company_id);
        });

        static::creating(function ($model) {
            if (app()->runningInConsole()) {
                return;
            }

            $user = Auth::user();
            if (! $user) {
                return;
            }

            if (! empty($model->company_id)) {
                return;
            }

            if ($user->company_id) {
                $model->company_id = $user->company_id;

                return;
            }

            $companyIdHeader = request()->header('X-Company-Id');
            if ($companyIdHeader && is_numeric($companyIdHeader)) {
                $model->company_id = (int) $companyIdHeader;

                return;
            }

            $onlyCompanyId = Company::query()->min('id');
            if ($onlyCompanyId) {
                $model->company_id = (int) $onlyCompanyId;
            }
        });
    }
}
