<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\JWTGuard;

class AuthController extends Controller
{
    protected function jwt(): JWTGuard
    {
        /** @var JWTGuard $guard */
        return Auth::guard('api');
    }
}
