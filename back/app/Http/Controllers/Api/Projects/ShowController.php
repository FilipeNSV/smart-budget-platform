<?php

namespace App\Http\Controllers\Api\Projects;

use App\Http\Requests\Projects\ShowRequest;
use App\Http\Resources\Api\Projects\ShowResource;
use App\Models\Project;

class ShowController extends ProjectController
{
    public function __invoke(ShowRequest $request, Project $project): ShowResource
    {
        $project->load(['customer']);

        return ShowResource::make($project)->addMetadata('actions', $this->getUserPermissions());
    }
}
