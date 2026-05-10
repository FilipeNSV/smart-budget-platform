<?php

namespace App\Http\Controllers\Api\Users;

use App\Http\Requests\Users\ShowRequest;
use App\Http\Resources\Api\Users\ProfileResource;
use App\Models\User;

class ProfileController extends UserController
{
    public function __invoke(ShowRequest $request, User $user): ProfileResource
    {
        return ProfileResource::make($user);
    }
}
