<?php

namespace App\Http\Controllers\Api\Users;

use App\Http\Requests\Users\ShowRequest;
use App\Http\Resources\Api\Users\ShowResource;
use App\Models\User;

class ShowController extends UserController
{
    public function __invoke(ShowRequest $request, User $user): ShowResource
    {
        $user->load([
            'contacts',
            'addresses',
            'permissions',
            'auditLogs' => fn ($q) => $q->latest(),
            'auditLogs.actor',
        ]);

        return ShowResource::make($user);
    }
}
