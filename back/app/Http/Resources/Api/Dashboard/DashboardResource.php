<?php

namespace App\Http\Resources\Api\Dashboard;

use App\Http\Resources\Api\BaseResource;
use App\Models\BudgetType;

class DashboardResource extends BaseResource
{
    protected function getBudgetTypes(): array
    {
        return $this->options(
            BudgetType::query()
                ->orderBy('name')
                ->pluck('name', 'uuid')
                ->toArray()
        );
    }
}
