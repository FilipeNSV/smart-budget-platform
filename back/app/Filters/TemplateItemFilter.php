<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class TemplateItemFilter
{
    public static function apply(Builder $query, array $filters): Builder
    {
        if (! empty($filters['search'])) {
            $search = trim((string) $filters['search']);

            $query->where(function ($builder) use ($search): void {
                $builder
                    ->where('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('unit', 'like', "%{$search}%")
                    ->orWhere('group_key', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['group_uuid'])) {
            $query->whereHas('group.parent', function ($builder) use ($filters): void {
                $builder->where('uuid', $filters['group_uuid']);
            });
        }

        if (! empty($filters['subgroup_uuid'])) {
            $query->whereHas('group', function ($builder) use ($filters): void {
                $builder->where('uuid', $filters['subgroup_uuid']);
            });
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $query->where('is_active', (bool) $filters['is_active']);
        }

        return $query;
    }
}
