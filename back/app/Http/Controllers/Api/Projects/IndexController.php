<?php

namespace App\Http\Controllers\Api\Projects;

use App\Filters\ProjectFilter;
use App\Http\Requests\Projects\IndexRequest;
use App\Http\Resources\Api\Projects\IndexResource;
use App\Models\Project;

class IndexController extends ProjectController
{
    public function __invoke(IndexRequest $request): IndexResource
    {
        /** @var User|null $user */
        $user = request()->user('api');

        $query = Project::query()
            ->with(['customer'])
            ->where('company_id', $user->company_id);

        $query = ProjectFilter::apply($query, $request->all());

        $count = $query->count();

        $projects = $this->applyPagination($query)->get();

        return IndexResource::make($projects)->count($count)->addMetadata('actions', $this->getUserPermissions());
    }
}
