<?php

namespace App\Http\Resources\Api\Budgets;

use App\Enums\BudgetStatus;
use App\Http\Resources\Api\BaseResource;
use App\Models\BudgetType;
use App\Models\Project;

class BudgetResource extends BaseResource
{
    protected function getProjects(): array
    {
        /** @var \App\Models\User|null $user */
        $user = request()->user('api');

        $query = Project::query()->orderBy('name');

        if ($user) {
            $query->where('company_id', $user->company_id);
        }

        return $this->options($query->pluck('name', 'uuid')->toArray());
    }

    protected function getBudgetTypes(): array
    {
        return $this->options(
            BudgetType::query()
                ->orderBy('name')
                ->pluck('name', 'uuid')
                ->toArray()
        );
    }

    protected function getStatusOptions(): array
    {
        return $this->enumOptions(BudgetStatus::class);
    }

    protected function itemFields(bool $includeSubtotal = false): array
    {
        $fields = [
            'description' => [
                'name' => 'description',
                'type' => 'text',
                'label' => 'Descricao',
                'required' => true,
            ],
            'unit' => [
                'name' => 'unit',
                'type' => 'text',
                'label' => 'Unidade',
            ],
            'quantity' => [
                'name' => 'quantity',
                'type' => 'decimal',
                'label' => 'Quantidade',
                'required' => true,
            ],
            'unit_price' => [
                'name' => 'unit_price',
                'type' => 'decimal',
                'label' => 'Valor unitario',
                'required' => true,
            ],
        ];

        if ($includeSubtotal) {
            $fields['subtotal'] = [
                'name' => 'subtotal',
                'type' => 'decimal',
                'label' => 'Subtotal',
                'disabled' => true,
            ];
        }

        return $fields;
    }
}
