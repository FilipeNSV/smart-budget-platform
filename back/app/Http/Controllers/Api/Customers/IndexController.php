<?php

namespace App\Http\Controllers\Api\Customers;

use App\Filters\CustomerFilter;
use App\Http\Requests\Customers\IndexRequest;
use App\Http\Resources\Api\Customers\IndexResource;
use App\Models\Customer;

class IndexController extends CustomerController
{
    public function __invoke(IndexRequest $request): IndexResource
    {
        /** @var User|null $user */
        $user = request()->user('api');

        $query = Customer::query()->where('company_id', $user->company_id);

        $query = CustomerFilter::apply($query, $request->all());

        $count = $query->count();

        $customers = $this->applyPagination($query)->get();

        return IndexResource::make($customers)->count($count)->addMetadata('actions', $this->getUserPermissions());
    }
}
