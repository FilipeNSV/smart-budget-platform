<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class ProjectProposalFilter
{
    public static function apply(Builder $query, array $filters): Builder
    {
        if (isset($filters['proposal_number'])) {
            $query->where('proposal_number', 'like', '%'.$filters['proposal_number'].'%');
        }

        if (isset($filters['title'])) {
            $query->where('title', 'like', '%'.$filters['title'].'%');
        }

        if (! empty($filters['project'])) {
            $query->whereHas('project', function ($q) use ($filters) {
                $q->where('uuid', $filters['project']);
            });
        }

        if (! empty($filters['customer'])) {
            $query->whereHas('project.customer', function ($q) use ($filters) {
                $q->where('uuid', $filters['customer']);
            });
        }

        if (isset($filters['created_at'])) {
            $query->whereDate('created_at', $filters['created_at']);
        }

        return $query;
    }
}
