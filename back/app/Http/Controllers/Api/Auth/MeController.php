<?php

namespace App\Http\Controllers\Api\Auth;

use App\Enums\ResourceUserPermissions;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class MeController extends AuthController
{
    public function __invoke(): JsonResponse
    {
        /** @var User $user */
        $user = $this->jwt()->user();

        if (! $user) {
            return response()->json([
                'error' => 'Unauthorized',
                'message' => 'Unauthenticated.',
            ], 401);
        }

        if (! $user->isActive()) {
            $this->jwt()->logout();

            return response()->json([
                'error' => 'Disabled',
                'message' => 'User account is disabled.',
            ], 403);
        }

        $response = [
            'uuid' => $user->uuid,
            'name' => $user->name,
        ];

        $response['menus'] = $this->getUserMenus($user);

        return response()->json($response, 200);
    }

    private function getUserMenus(User $user): array
    {
        if ($user->isAdmin()) {
            return ResourceUserPermissions::cases();
        }

        return $user->permissions->where('can_index', true)->pluck('resource')->toArray();
    }
}
