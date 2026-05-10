<?php

namespace App\Http\Resources\Api\Projects;

class IndexResource extends ProjectResource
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
                    ['key' => 'customer', 'label' => 'Cliente'],
                    ['key' => 'budgets', 'label' => 'Orçamentos'],
                    ['key' => 'created_at', 'label' => 'Data do Registro'],
                ],
            ],
            'filters' => [
                'name' => [
                    'name' => 'name',
                    'type' => 'text',
                    'label' => 'Nome',
                ],
                'customer' => [
                    'name' => 'customer',
                    'type' => 'select',
                    'label' => 'Cliente',
                    'options' => $this->getCustomers(),
                ],
                'budgets' => [
                    'name' => 'budgets',
                    'type' => 'text',
                    'label' => 'Orçamentos',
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

        foreach ($this->resource as $project) {
            $rows[] = [
                'uuid' => $project->uuid,
                'name' => $project->name,
                'customer' => $project->customer?->name,
                'budgets' => $this->getBudgets($project->id),
                'created_at' => $project->created_at?->toIso8601String(),
            ];
        }

        return [
            'table' => [
                'rows' => $rows,
            ],
        ];
    }
}
