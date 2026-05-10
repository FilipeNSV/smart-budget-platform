<?php

namespace App\Http\Resources\Api\Customers;

use App\Http\Resources\Api\HelperResource;

class CreateResource extends CustomerResource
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
        return [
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
                'required' => false,
            ],
            'phone' => [
                'name' => 'phone',
                'type' => 'text',
                'label' => 'Telefone',
                'required' => false,
            ],
            'cnpj' => [
                'name' => 'cnpj',
                'type' => 'cnpj',
                'label' => 'CNPJ',
                'required' => false,
            ],
            'cpf' => [
                'name' => 'cpf',
                'type' => 'cpf',
                'label' => 'CPF',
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
    }
}
