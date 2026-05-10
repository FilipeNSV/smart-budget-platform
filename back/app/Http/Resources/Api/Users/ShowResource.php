<?php

namespace App\Http\Resources\Api\Users;

use App\Http\Resources\Api\HelperResource;

class ShowResource extends UserResource
{
    public function toArray($request): array
    {
        return [
            'status' => $this->status,
            'fields' => $this->fields(),
            'result' => $this->result(),
        ];
    }

    private function fields(): array
    {
        $fields = [
            'name' => [
                'name' => 'name',
                'type' => 'text',
                'label' => 'Nome',
                'required' => true,
            ],
            'email' => [
                'name' => 'email',
                'type' => 'email',
                'label' => 'E-mail',
                'disabled' => true,
            ],
            'role' => [
                'name' => 'role',
                'type' => 'select',
                'label' => 'Função',
                'options' => $this->getUserRoleOptions(),
                'required' => true,
            ],
            'is_active' => [
                'name' => 'is_active',
                'type' => 'boolean',
                'label' => 'Ativo',
            ],
            'cpf' => [
                'name' => 'cpf',
                'type' => 'cpf',
                'label' => 'CPF',
                'disabled' => true,
            ],
            'phone' => [
                'name' => 'phone',
                'type' => 'text',
                'label' => 'Telefone',
            ],
            'created_at' => [
                'name' => 'created_at',
                'type' => 'datetime',
                'label' => 'Criado em',
                'disabled' => true,
            ],

            'contacts' => [
                'name' => 'contacts',
                'type' => 'repeater',
                'label' => 'Contatos',
                'item_label' => 'Contato',
                'fields' => HelperResource::contactItemFields(),
            ],

            'addresses' => [
                'name' => 'addresses',
                'type' => 'repeater',
                'label' => 'Endereços',
                'item_label' => 'Endereço',
                'fields' => HelperResource::addressItemFields(),
            ],

            'logs' => [
                'name' => 'logs',
                'type' => 'repeater',
                'label' => 'Histórico do usuário',
                'item_label' => 'Histórico',
                'fields' => HelperResource::logItemFields(),
                'visible_on' => 'show',
            ],
        ];

        if ($this->canPermissions()) {
            $fields['permissions'] = [
                'name' => 'permissions',
                'type' => 'repeater',
                'label' => 'Permissões',
                'item_label' => 'Permissão',
                'fields' => HelperResource::permissionItemFields(),
            ];
        }

        /** @var User $authUser */
        $authUser = auth('api')->user();

        if ($authUser && $authUser->canUpdatePassword()) {
            $fields['password'] = [
                'name' => 'password',
                'type' => 'password',
                'label' => 'Senha',
                'placeholder' => '********',
            ];
        }

        return $fields;
    }

    private function result(): array
    {
        $addresses = [];

        foreach ($this->addresses as $address) {
            $addresses[] = [
                'uuid' => $address->uuid,
                'country' => $address->country,
                'zip_code' => $address->zip_code,
                'state' => $address->state,
                'city' => $address->city,
                'district' => $address->district,
                'street' => $address->street,
                'number' => $address->number,
                'complement' => $address->complement,
            ];
        }

        $contacts = [];

        foreach ($this->contacts as $contact) {
            $contacts[] = [
                'uuid' => $contact->uuid,
                'field' => $contact->field->value,
                'value' => $contact->value,
            ];
        }

        $logs = [];

        foreach ($this->auditLogs as $log) {
            $logs[] = [
                'uuid' => $log->uuid,
                'created_at' => $log->created_at?->toIso8601String(),
                'event' => $log->event,
                'title' => $log->title,
                'description' => $log->description,
                'actor' => $log->actor?->name ?? '-',
            ];
        }

        $permissions = [];

        if ($this->canPermissions()) {
            foreach ($this->permissions as $permission) {
                $permissions[] = [
                    'uuid' => $permission->uuid,
                    'resource' => $permission->resource->value,
                    'can_create' => $permission->can_create ?? false,
                    'can_index' => $permission->can_index ?? false,
                    'can_show' => $permission->can_show ?? false,
                    'can_edit' => $permission->can_edit ?? false,
                    'can_delete' => $permission->can_delete ?? false,
                ];
            }
        }

        return [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role?->value,
            'role_label' => $this->role?->getLabel(),
            'is_active' => $this->is_active,
            'cpf' => $this->cpf,
            'phone' => $this->phone,
            'created_at' => $this->created_at?->toIso8601String(),

            'contacts' => $contacts,
            'addresses' => $addresses,
            'logs' => $logs,
            'permissions' => $permissions,
        ];
    }
}
