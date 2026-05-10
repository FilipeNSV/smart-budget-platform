<?php

namespace App\Http\Controllers\Api\Auth;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoginController extends AuthController
{
    /**
     * Get a JWT via given credentials.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (! $token = $this->jwt()->attempt($credentials)) {
            return response()->json([
                'error' => 'Unauthorized',
                'message' => 'Incorrect email or password.',
            ], 401);
        }

        /** @var User $user */
        $user = $this->jwt()->user();

        if (! $user->isActive()) {
            $this->jwt()->logout();

            return response()->json([
                'error' => 'Disabled',
                'message' => 'User account is disabled.',
            ], 403);
        }

        return response()->json(['access_token' => $token], 200);
    }
}
