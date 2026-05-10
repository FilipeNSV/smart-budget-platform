<?php

namespace App\Http\Controllers\Api\Customers;

use App\Http\Requests\Customers\CreateRequest;
use App\Http\Resources\Api\Customers\CreateResource;

class CreateController extends CustomerController
{
    public function __invoke(CreateRequest $request): CreateResource
    {
        return CreateResource::make('create');
    }
}
