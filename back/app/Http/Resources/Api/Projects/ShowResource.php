<?php

namespace App\Http\Resources\Api\Projects;

class ShowResource extends ProjectResource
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
            'name' => [
                'name' => 'name',
                'type' => 'text',
                'label' => 'Nome',
                'required' => true,
            ],
            'customer' => [
                'name' => 'customer',
                'type' => 'select',
                'label' => 'Cliente',
                'options' => $this->getCustomers(),
                'required' => true,
            ],
            'budgets' => [
                'name' => 'budgets',
                'type' => 'text',
                'label' => 'Orçamentos',
            ],
            'created_at' => [
                'name' => 'created_at',
                'type' => 'datetime',
                'label' => 'Criado em',
                'disabled' => true,
            ],
            'description' => [
                'name' => 'description',
                'type' => 'textarea',
                'label' => 'Descricao',
                'required' => true,
            ],
        ];
    }

    private function result(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'customer' => $this->customer?->uuid,
            'budgets' => $this->getBudgets($this->id),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
