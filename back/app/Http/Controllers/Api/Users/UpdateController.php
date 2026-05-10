<?php

namespace App\Http\Controllers\Api\Users;

use App\Enums\AuditModelType;
use App\Http\Requests\Users\UpdateRequest;
use App\Http\Resources\Api\Users\ShowResource;
use App\Models\User;
use App\Services\Audit\AuditLogger;

class UpdateController extends UserController
{
    protected array $logLabels = [
        'name' => 'Nome',
        'email' => 'E-mail',
        'role' => 'Perfil',
        'cpf' => 'CPF',
        'phone' => 'Telefone',
        'is_active' => 'Status',
    ];

    public function __invoke(UpdateRequest $request, User $user, AuditLogger $audit): ShowResource
    {
        $data = $request->validated();

        /** @var User $authUser */
        $authUser = auth('api')->user();

        if ($authUser && $authUser->canUpdatePassword()) {
            unset($data['password']);
        }

        $before = $user->only(array_keys($this->logLabels));

        // 1) atualiza campos do user
        $user->update(collect($data)->except(['contacts', 'addresses', 'permissions'])->toArray());

        $after = $user->fresh()->only(array_keys($this->logLabels));

        $description = $audit->buildChangesDescription($before, $after, $this->logLabels);

        $audit->log(
            auth('api')->user(),
            AuditModelType::USER,
            $user->uuid,
            'updated',
            'Atualização de usuário',
            $description !== '' ? $description : 'Usuário atualizado.'
        );

        // 2) sincroniza contatos
        if (array_key_exists('contacts', $data)) {
            $incoming = collect($data['contacts'] ?? []);

            // remove os que não vieram mais
            $keepUuids = $incoming->pluck('uuid')->filter()->values();
            $user->contacts()->whereNotIn('uuid', $keepUuids)->delete();

            // upsert por uuid
            foreach ($incoming as $row) {
                $payload = [
                    'field' => $row['field'] ?? null,
                    'value' => $row['value'] ?? null,
                ];

                if (! empty($row['uuid'])) {
                    $user->contacts()->updateOrCreate(['uuid' => $row['uuid']], $payload);
                } else {
                    $user->contacts()->create($payload);
                }
            }
        }

        // 3) sincroniza endereços
        if (array_key_exists('addresses', $data)) {
            $incoming = collect($data['addresses'] ?? []);

            $keepUuids = $incoming->pluck('uuid')->filter()->values();
            $user->addresses()->whereNotIn('uuid', $keepUuids)->delete();

            foreach ($incoming as $row) {
                $payload = collect($row)->except(['uuid'])->toArray();

                if (! empty($row['uuid'])) {
                    $user->addresses()->updateOrCreate(['uuid' => $row['uuid']], $payload);
                } else {
                    $user->addresses()->create($payload);
                }
            }
        }

        // 4) sincroniza permissões
        if (array_key_exists('permissions', $data) && $this->canPermissions()) {
            $incoming = collect($data['permissions'] ?? []);

            $keepUuids = $incoming->pluck('uuid')->filter()->values();
            $user->permissions()->whereNotIn('uuid', $keepUuids)->delete();

            foreach ($incoming as $row) {
                $payload = collect($row)->except(['uuid'])->toArray();

                if (! empty($row['uuid'])) {
                    $user->permissions()->updateOrCreate(['uuid' => $row['uuid']], $payload);
                } else {
                    $user->permissions()->create($payload);
                }
            }
        }

        $user->load(['contacts', 'addresses', 'permissions']);

        return new ShowResource($user);
    }
}
