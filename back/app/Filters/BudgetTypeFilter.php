<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class BudgetTypeFilter
{
    public static function apply(Builder $query, array $filters): Builder
    {
        if (isset($filters['name'])) {
            $query->where('name', 'like', '%'.$filters['name'].'%');
        }

        if (isset($filters['created_at'])) {
            $query->whereDate('created_at', $filters['created_at']);
        }

        return $query;
    }
}
