<?php

namespace App\Http\Controllers\Api\Users;

use App\Filters\UserFilter;
use App\Http\Requests\Users\IndexRequest;
use App\Http\Resources\Api\Users\IndexResource;
use App\Models\User;

class IndexController extends UserController
{
    public function __invoke(IndexRequest $request): IndexResource
    {
        /** @var User|null $user */
        $user = request()->user('api');

        $query = User::query()->where('company_id', $user->company_id)->where('is_admin', false);

        $query = UserFilter::apply($query, $request->all());

        $count = $query->count();

        $users = $this->applyPagination($query)->get();

        return IndexResource::make($users)->count($count)->addMetadata('actions', $this->getUserPermissions());
    }
}
