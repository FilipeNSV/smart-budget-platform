<?php

namespace App\Http\Resources\Api\Budgets;

use App\Models\Project;

class CreateResource extends BudgetResource
{
    public function toArray($request): array
    {
        /** @var Project|null $project */
        $project = $this->resource instanceof Project ? $this->resource : null;

        return [
            'status' => $this->status,
            'fields' => [
                'project' => [
                    'name' => 'project',
                    'type' => 'select',
                    'label' => 'Projeto',
                    'options' => $this->getProjects(),
                    'required' => true,
                    'disabled' => $project !== null,
                ],
                'budget_type' => [
                    'name' => 'budget_type',
                    'type' => 'select',
                    'label' => 'Categoria',
                    'options' => $this->getBudgetTypes(),
                ],
                'simple_adjustment' => [
                    'name' => 'simple_adjustment',
                    'type' => 'decimal',
                    'label' => 'Ajuste simples',
                ],
                'items' => [
                    'name' => 'items',
                    'type' => 'repeater',
                    'label' => 'Itens',
                    'fields' => $this->itemFields(),
                ],
            ],
            'result' => [
                'project' => $project?->uuid,
                'budget_type' => null,
                'status' => 'draft',
                'simple_adjustment' => '0.00',
                'subtotal' => '0.00',
                'total' => '0.00',
                'items' => [],
            ],
        ];
    }
}
