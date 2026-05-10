<?php

namespace App\Http\Controllers\Api\Users;

use App\Enums\ResourceUserPermissions;
use App\Http\Controllers\Api\ApiController;
use App\Models\User;

class UserController extends ApiController
{
    protected function getUserPermissions(): array
    {
        /** @var User|null $user */
        $user = request()->user('api');

        if (! $user) {
            return [];
        }

        return $user->permissionsMap(ResourceUserPermissions::USERS->value);
    }

    protected function canPermissions(): bool
    {
        /** @var User|null $user */
        $user = request()->user('api');

        $userPermissions = $user?->permissionsMap(ResourceUserPermissions::PERMISSIONS->value);

        return (! empty($userPermissions) && ! in_array(false, array_values($userPermissions))) || $user?->isAdmin();
    }
}
