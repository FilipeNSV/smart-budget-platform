<?php

namespace App\Http\Controllers\Api\Projects;

use App\Http\Requests\Projects\CreateRequest;
use App\Http\Resources\Api\Projects\CreateResource;

class CreateController extends ProjectController
{
    public function __invoke(CreateRequest $request): CreateResource
    {
        return CreateResource::make('create');
    }
}
