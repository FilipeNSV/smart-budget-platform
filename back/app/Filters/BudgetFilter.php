<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class BudgetFilter
{
    public static function apply(Builder $query, array $filters): Builder
    {
        if (! empty($filters['project'])) {
            $query->whereHas('project', function ($q) use ($filters) {
                $q->where('uuid', $filters['project']);
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['created_at'])) {
            $query->whereDate('created_at', $filters['created_at']);
        }

        return $query;
    }
}
