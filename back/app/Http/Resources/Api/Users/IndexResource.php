<?php

namespace App\Http\Resources\Api\Users;

class IndexResource extends UserResource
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
                    ['key' => 'role', 'label' => 'Tipo'],
                    ['key' => 'is_active', 'label' => 'Status'],
                    ['key' => 'created_at', 'label' => 'Data do Registro'],
                ],
            ],
            'filters' => [
                'name' => [
                    'name' => 'name',
                    'type' => 'text',
                    'label' => 'Nome',
                ],
                'role' => [
                    'name' => 'role',
                    'type' => 'select',
                    'label' => 'Função',
                    'options' => $this->getUserRoleOptions(),
                ],
                'is_active' => [
                    'name' => 'is_active',
                    'type' => 'select',
                    'label' => 'Status',
                    'options' => [
                        ['label' => 'Ativo', 'value' => true],
                        ['label' => 'Inativo', 'value' => false],
                    ],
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

        foreach ($this->resource as $user) {
            $rows[] = [
                'uuid' => $user->uuid,
                'name' => $user->name,
                'role' => $user->role?->getLabel(),
                'is_active' => (bool) $user->is_active,
                'created_at' => $user->created_at?->toIso8601String(),
            ];
        }

        return [
            'table' => [
                'rows' => $rows,
            ],
        ];
    }
}
