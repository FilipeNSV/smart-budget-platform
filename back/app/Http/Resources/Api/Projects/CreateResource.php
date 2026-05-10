<?php

namespace App\Http\Resources\Api\Projects;

class CreateResource extends ProjectResource
{
    public function toArray($request): array
    {
        return [
            'status' => $this->status,
            'fields' => $this->fields(),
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
            'description' => [
                'name' => 'description',
                'type' => 'textarea',
                'label' => 'Descricao',
                'required' => true,
            ],
        ];
    }
}
