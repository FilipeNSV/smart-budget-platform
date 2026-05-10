<?php

namespace App\Http\Resources\Api\Customers;

use App\Http\Resources\Api\HelperResource;

class ShowResource extends CustomerResource
{
    public function toArray($request): array
    {
        return [
            'status' => $this->status,
            'fields' => $this->fields(),
            'result' => $this->result(),
        ];
    }

    /**
     * Form schema for "show/edit" page.
     */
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
                'disabled' => false,
            ],
            'phone' => [
                'name' => 'phone',
                'type' => 'text',
                'label' => 'Telefone',
            ],
            'cnpj' => [
                'name' => 'cnpj',
                'type' => 'cnpj',
                'label' => 'CNPJ',
            ],
            'cpf' => [
                'name' => 'cpf',
                'type' => 'cpf',
                'label' => 'CPF',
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

        return [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'cnpj' => $this->cnpj,
            'cpf' => $this->cpf,
            'created_at' => $this->created_at?->toIso8601String(),

            'contacts' => $contacts,
            'addresses' => $addresses,
        ];
    }
}
