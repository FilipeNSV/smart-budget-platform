<?php

namespace App\Http\Controllers\Api\Budgets;

use App\Http\Requests\Budgets\CreateRequest;
use App\Http\Resources\Api\Budgets\CreateResource;
use App\Models\Project;

class CreateController extends BudgetController
{
    public function __invoke(CreateRequest $request): CreateResource
    {
        $project = null;

        if ($request->validated('project')) {
            $project = Project::query()->where('uuid', $request->validated('project'))->first();
        }

        return CreateResource::make($project ?? 'create');
    }
}
