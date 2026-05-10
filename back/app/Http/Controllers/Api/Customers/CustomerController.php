<?php

namespace App\Http\Controllers\Api\Customers;

use App\Enums\ResourceUserPermissions;
use App\Http\Controllers\Api\ApiController;
use App\Models\User;

class CustomerController extends ApiController
{
    protected function getUserPermissions(): array
    {
        /** @var User|null $user */
        $user = request()->user('api');

        if (! $user) {
            return [];
        }

        return $user->permissionsMap(ResourceUserPermissions::CUSTOMERS->value);
    }
}
