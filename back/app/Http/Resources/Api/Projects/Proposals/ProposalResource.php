<?php

namespace App\Http\Resources\Api\Projects\Proposals;

use App\Http\Resources\Api\BaseResource;
use App\Models\Budget;
use App\Models\Customer;
use App\Models\Project;

class ProposalResource extends BaseResource
{
    protected function getProjects(): array
    {
        return $this->options(
            Project::query()
                ->orderBy('name')
                ->pluck('name', 'uuid')
                ->toArray()
        );
    }

    protected function getCustomers(): array
    {
        return $this->options(
            Customer::query()
                ->orderBy('name')
                ->pluck('name', 'uuid')
                ->toArray()
        );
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

    protected function buildInitialItems(Project $project): array
    {
        $latestBudget = Budget::query()
            ->with('items')
            ->where('project_id', $project->id)
            ->latest('id')
            ->first();

        if (! $latestBudget) {
            return [];
        }

        return $latestBudget->items
            ->map(fn ($item) => [
                'description' => $item->description,
                'unit' => $item->unit,
                'quantity' => round((float) $item->quantity, 4),
                'unit_price' => round((float) $item->unit_cost, 4),
                'subtotal' => round((float) $item->total, 2),
            ])
            ->values()
            ->toArray();
    }
}
