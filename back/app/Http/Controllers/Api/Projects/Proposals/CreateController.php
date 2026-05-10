<?php

namespace App\Http\Controllers\Api\Projects\Proposals;

use App\Http\Requests\Projects\Proposals\CreateRequest;
use App\Http\Resources\Api\Projects\Proposals\CreateResource;
use App\Models\Project;

class CreateController extends ProposalController
{
    public function __invoke(CreateRequest $request): CreateResource
    {
        $project = Project::query()
            ->with(['customer', 'budgets.items'])
            ->where('uuid', $request->validated('project'))
            ->firstOrFail();

        return CreateResource::make($project);
    }
}
