<?php

namespace App\Http\Controllers\Api\Users;

use App\Enums\AuditModelType;
use App\Http\Requests\Users\DestroyRequest;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DestroyController extends UserController
{
    public function __invoke(DestroyRequest $request, User $user): JsonResponse
    {
        DB::transaction(function () use ($user) {
            if (method_exists($user, 'menus')) {
                $user->menus()->detach();
            }

            if (method_exists($user, 'contacts')) {
                $user->contacts()->delete();
            }

            if (method_exists($user, 'addresses')) {
                $user->addresses()->delete();
            }

            if (method_exists($user, 'permissions')) {
                $user->permissions()->delete();
            }

            $user->delete();

            app(AuditLogger::class)->log(
                auth('api')->user(),
                AuditModelType::USER,
                $user->uuid,
                'deleted',
                'Remoção de usuário',
                'Usuário removido com sucesso.'
            );
        });

        return response()->json([
            'status' => [
                'code' => 200,
                'text' => 'Usuário removido com sucesso.',
            ],
        ]);
    }
}
