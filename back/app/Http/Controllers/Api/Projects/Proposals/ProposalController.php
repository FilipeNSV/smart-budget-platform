<?php

namespace App\Http\Controllers\Api\Projects\Proposals;

use App\Enums\ResourceUserPermissions;
use App\Http\Controllers\Api\ApiController;
use App\Models\User;

class ProposalController extends ApiController
{
    protected function getUserPermissions(): array
    {
        /** @var User|null $user */
        $user = request()->user('api');

        if (! $user) {
            return [];
        }

        return $user->permissionsMap(ResourceUserPermissions::PROJECT_PROPOSALS->value);
    }
}
