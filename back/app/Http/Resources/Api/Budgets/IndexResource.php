<?php

namespace App\Http\Resources\Api\Budgets;

class IndexResource extends BudgetResource
{
    public function toArray($request): array
    {
        return [
            'status' => $this->status,
            'fields' => [
                'table' => [
                    'headers' => [
                        ['key' => 'project', 'label' => 'Projeto'],
                        ['key' => 'budget_type', 'label' => 'Categoria'],
                        ['key' => 'items_count', 'label' => 'Itens'],
                        ['key' => 'status', 'label' => 'Status'],
                        ['key' => 'subtotal', 'label' => 'Subtotal'],
                        ['key' => 'simple_adjustment', 'label' => 'Ajuste'],
                        ['key' => 'total', 'label' => 'Total'],
                        ['key' => 'created_at', 'label' => 'Criado em'],
                    ],
                ],
                'filters' => [
                    'project' => [
                        'name' => 'project',
                        'type' => 'select',
                        'label' => 'Projeto',
                        'options' => $this->getProjects(),
                    ],
                    'status' => [
                        'name' => 'status',
                        'type' => 'select',
                        'label' => 'Status',
                        'options' => $this->getStatusOptions(),
                    ],
                    'created_at' => [
                        'name' => 'created_at',
                        'type' => 'date',
                        'label' => 'Criado em',
                    ],
                ],
            ],
            'result' => [
                'table' => [
                    'rows' => collect($this->resource)->map(fn ($budget) => [
                        'uuid' => $budget->uuid,
                        'project' => $budget->project?->name,
                        'budget_type' => $budget->type?->name,
                        'items_count' => (int) ($budget->items_count ?? 0),
                        'status' => $budget->status?->getLabel(),
                        'subtotal' => (string) $budget->direct_cost,
                        'simple_adjustment' => (string) $budget->indirect_cost,
                        'total' => (string) $budget->final_price,
                        'created_at' => $budget->created_at?->toIso8601String(),
                    ])->values()->toArray(),
                ],
            ],
        ];
    }
}
