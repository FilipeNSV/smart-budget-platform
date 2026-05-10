<?php

namespace App\Http\Controllers\Api\Customers;

use App\Http\Requests\Customers\ShowRequest;
use App\Http\Resources\Api\Customers\ShowResource;
use App\Models\Customer;

class ShowController extends CustomerController
{
    public function __invoke(ShowRequest $request, Customer $customer): ShowResource
    {
        return ShowResource::make($customer);
    }
}
