<?php

namespace App\Http\Controllers\Api\Budgets;

use App\Http\Requests\Budgets\ShowRequest;
use App\Http\Resources\Api\Budgets\ShowResource;
use App\Models\Budget;

class ShowController extends BudgetController
{
    public function __invoke(ShowRequest $request, Budget $budget): ShowResource
    {
        return ShowResource::make($budget->load(['project', 'type', 'items']))
            ->addMetadata('actions', $this->getUserPermissions());
    }
}
