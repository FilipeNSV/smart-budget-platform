<?php

namespace App\Http\Resources\Api\Users;

use App\Http\Resources\Api\HelperResource;

class ProfileResource extends UserResource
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
                'disabled' => true,
            ],
            'is_active' => [
                'name' => 'is_active',
                'type' => 'boolean',
                'label' => 'Ativo',
                'disabled' => true,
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
        ];

        /** @var User $user */
        $user = auth('api')->user();

        if ($user && $user->isAdmin()) {
            $fields['password'] = [
                'name' => 'password',
                'type' => 'password',
                'label' => 'Senha',
            ];
        }

        return $fields;
    }

    private function result(): array
    {
        $contacts = [];

        foreach ($this->contacts as $contact) {
            $contacts[] = [
                'uuid' => $contact->uuid,
                'field' => $contact->field->value,
                'value' => $contact->value,
            ];
        }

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

        return [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role?->value,
            'is_active' => $this->is_active,
            'cpf' => $this->cpf,
            'phone' => $this->phone,
            'created_at' => $this->created_at?->toIso8601String(),
            'contacts' => $contacts,
            'addresses' => $addresses,
        ];
    }
}
