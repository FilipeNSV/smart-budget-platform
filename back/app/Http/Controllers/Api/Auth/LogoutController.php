<?php

namespace App\Http\Controllers\Api\Auth;

use Illuminate\Http\JsonResponse;

class LogoutController extends AuthController
{
    public function __invoke(): JsonResponse
    {
        $this->jwt()->logout();

        return response()->json([
            'status' => 'success',
            'message' => 'Logged out successfully.',
        ], 200);
    }
}
