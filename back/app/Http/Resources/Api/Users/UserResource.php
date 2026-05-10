<?php

namespace App\Http\Resources\Api\Users;

use App\Enums\ResourceUserPermissions;
use App\Enums\UserRole;
use App\Http\Resources\Api\BaseResource;
use App\Models\Company;

class UserResource extends BaseResource
{
    protected function getUserRoleOptions(): array
    {
        return array_values($this->enumOptions(UserRole::class));
    }

    protected function getCompanyOptions(): array
    {
        return Company::select(['name as label', 'id as value'])
            ->orderBy('label')
            ->get()
            ->toArray();
    }

    protected function canPermissions(): bool
    {
        /** @var \App\Models\User|null */
        $user = request()->user('api');

        $userPermissions = $user?->permissionsMap(ResourceUserPermissions::PERMISSIONS->value);

        return (! empty($userPermissions) && ! in_array(false, array_values($userPermissions))) || $user?->isAdmin();
    }
}
