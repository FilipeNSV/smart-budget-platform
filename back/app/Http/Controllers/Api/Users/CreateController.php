<?php

namespace App\Http\Controllers\Api\Users;

use App\Http\Requests\Users\CreateRequest;
use App\Http\Resources\Api\Users\CreateResource;

class CreateController extends UserController
{
    public function __invoke(CreateRequest $request): CreateResource
    {
        return CreateResource::make('create');
    }
}
