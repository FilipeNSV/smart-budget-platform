<?php

namespace App\Http\Controllers\Api\Users;

use App\Enums\AuditModelType;
use App\Http\Requests\Users\StoreRequest;
use App\Http\Resources\Api\Users\ShowResource;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use Illuminate\Support\Facades\DB;

class StoreController extends UserController
{
    public function __invoke(StoreRequest $request): ShowResource
    {
        $data = $request->validated();

        if (empty($data['company_id'])) {
            $data['company_id'] = auth('api')->user()->company_id;
        }

        $contacts = $data['contacts'] ?? [];
        $addresses = $data['addresses'] ?? [];
        $permissions = $data['permissions'] ?? [];

        unset($data['contacts'], $data['addresses'], $data['permissions']);

        $user = DB::transaction(function () use ($data, $contacts, $addresses, $permissions) {
            /** @var User $user */
            $user = User::create($data);

            if (! empty($contacts)) {
                $user->contacts()->createMany($contacts);
            }

            if (! empty($addresses)) {
                $user->addresses()->createMany($addresses);
            }

            if (! empty($permissions) && $this->canPermissions()) {
                $user->permissions()->createMany($permissions);
            }

            app(AuditLogger::class)->log(
                auth('api')->user(),
                AuditModelType::USER,
                $user->uuid,
                'created',
                'Registro de usuário',
                'Usuário registrado com sucesso.'
            );

            return $user->load(['company', 'contacts', 'addresses', 'permissions']);
        });

        return new ShowResource($user);
    }
}
