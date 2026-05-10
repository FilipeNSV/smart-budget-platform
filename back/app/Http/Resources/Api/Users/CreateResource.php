<?php

namespace App\Http\Resources\Api\Users;

use App\Http\Resources\Api\HelperResource;

class CreateResource extends UserResource
{
    public function toArray($request): array
    {
        return [
            'status' => $this->status,
            'fields' => $this->fields(),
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
                'required' => true,
            ],
            'password' => [
                'name' => 'password',
                'type' => 'password',
                'label' => 'Senha',
                'required' => true,
            ],
            'role' => [
                'name' => 'role',
                'type' => 'select',
                'label' => 'Função',
                'options' => $this->getUserRoleOptions(),
                'required' => true,
            ],
            'cpf' => [
                'name' => 'cpf',
                'type' => 'cpf',
                'label' => 'CPF',
                'required' => false,
            ],
            'phone' => [
                'name' => 'phone',
                'type' => 'numeric',
                'label' => 'Telefone',
                'required' => false,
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

        return $fields;
    }
}
