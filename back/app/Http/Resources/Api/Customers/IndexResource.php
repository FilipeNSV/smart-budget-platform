<?php

namespace App\Http\Resources\Api\Customers;

class IndexResource extends CustomerResource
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
        return [
            'table' => [
                'headers' => [
                    ['key' => 'name', 'label' => 'Nome'],
                    ['key' => 'email', 'label' => 'E-mail'],
                    ['key' => 'phone', 'label' => 'Telefone'],
                    ['key' => 'created_at', 'label' => 'Data do Registro'],
                ],
            ],
            'filters' => [
                'name' => [
                    'name' => 'name',
                    'type' => 'text',
                    'label' => 'Nome',
                ],
                'created_at' => [
                    'name' => 'created_at',
                    'type' => 'date',
                    'label' => 'Registro',
                ],
            ],
        ];
    }

    private function result(): array
    {
        $rows = [];

        foreach ($this->resource as $customer) {
            $rows[] = [
                'uuid' => $customer->uuid,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone,
                'created_at' => $customer->created_at?->toIso8601String(),
            ];
        }

        return [
            'table' => [
                'rows' => $rows,
            ],
        ];
    }
}
