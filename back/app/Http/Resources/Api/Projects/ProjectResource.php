<?php

namespace App\Http\Resources\Api\Projects;

use App\Http\Resources\Api\BaseResource;
use App\Models\Budget;
use App\Models\Customer;

class ProjectResource extends BaseResource
{
    protected function getCustomers(): array
    {
        return $this->options(
            Customer::query()
                ->orderBy('name')
                ->pluck('name', 'uuid')
                ->toArray()
        );
    }

    protected function getBudgets(int $projectId): int
    {
        return Budget::query()
            ->where('project_id', $projectId)
            ->count();
    }
}
