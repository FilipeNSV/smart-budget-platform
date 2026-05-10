<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class ProjectFilter
{
    public static function apply(Builder $query, array $filters): Builder
    {
        if (isset($filters['name'])) {
            $query->where('name', 'like', '%'.$filters['name'].'%');
        }

        if (! empty($filters['customer'])) {
            $query->whereHas('customer', function ($q) use ($filters) {
                $q->where('uuid', $filters['customer']);
            });
        }

        if (isset($filters['created_at'])) {
            $query->whereDate('created_at', $filters['created_at']);
        }

        return $query;
    }
}
