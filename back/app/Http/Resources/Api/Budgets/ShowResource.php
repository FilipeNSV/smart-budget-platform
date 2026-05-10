<?php

namespace App\Http\Resources\Api\Budgets;

class ShowResource extends BudgetResource
{
    public function toArray($request): array
    {
        $budget = $this->resource;

        return [
            'status' => $this->status,
            'fields' => [
                'project' => [
                    'name' => 'project',
                    'type' => 'select',
                    'label' => 'Projeto',
                    'options' => $this->getProjects(),
                    'disabled' => true,
                ],
                'budget_type' => [
                    'name' => 'budget_type',
                    'type' => 'select',
                    'label' => 'Categoria',
                    'options' => $this->getBudgetTypes(),
                ],
                'status' => [
                    'name' => 'status',
                    'type' => 'select',
                    'label' => 'Status',
                    'options' => $this->getStatusOptions(),
                    'required' => true,
                ],
                'simple_adjustment' => [
                    'name' => 'simple_adjustment',
                    'type' => 'decimal',
                    'label' => 'Ajuste simples',
                ],
                'subtotal' => [
                    'name' => 'subtotal',
                    'type' => 'decimal',
                    'label' => 'Subtotal',
                    'disabled' => true,
                ],
                'total' => [
                    'name' => 'total',
                    'type' => 'decimal',
                    'label' => 'Total',
                    'disabled' => true,
                ],
                'created_at' => [
                    'name' => 'created_at',
                    'type' => 'datetime',
                    'label' => 'Criado em',
                    'disabled' => true,
                ],
                'items' => [
                    'name' => 'items',
                    'type' => 'repeater',
                    'label' => 'Itens',
                    'fields' => $this->itemFields(true),
                ],
            ],
            'result' => [
                'uuid' => $budget->uuid,
                'project' => $budget->project?->uuid,
                'budget_type' => $budget->type?->uuid,
                'status' => $budget->status?->value ?? $budget->status,
                'simple_adjustment' => (string) $budget->indirect_cost,
                'subtotal' => (string) $budget->direct_cost,
                'total' => (string) $budget->final_price,
                'created_at' => $budget->created_at?->toIso8601String(),
                'items' => $budget->items->map(fn ($item) => [
                    'description' => $item->description,
                    'unit' => $item->unit,
                    'quantity' => (string) $item->quantity,
                    'unit_price' => (string) $item->unit_cost,
                    'subtotal' => (string) $item->total,
                ])->values()->toArray(),
            ],
        ];
    }
}
