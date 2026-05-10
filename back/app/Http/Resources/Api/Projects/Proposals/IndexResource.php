<?php

namespace App\Http\Resources\Api\Projects\Proposals;

class IndexResource extends ProposalResource
{
    public function toArray($request): array
    {
        return [
            'status' => $this->status,
            'fields' => [
                'table' => [
                    'headers' => [
                        ['key' => 'proposal_number', 'label' => 'Numero'],
                        ['key' => 'title', 'label' => 'Titulo'],
                        ['key' => 'project', 'label' => 'Projeto'],
                        ['key' => 'client_name', 'label' => 'Cliente'],
                        ['key' => 'total_value', 'label' => 'Total'],
                        ['key' => 'created_at', 'label' => 'Criado em'],
                    ],
                ],
                'filters' => [
                    'proposal_number' => [
                        'name' => 'proposal_number',
                        'type' => 'text',
                        'label' => 'Numero',
                    ],
                    'title' => [
                        'name' => 'title',
                        'type' => 'text',
                        'label' => 'Titulo',
                    ],
                    'project' => [
                        'name' => 'project',
                        'type' => 'select',
                        'label' => 'Projeto',
                        'options' => $this->getProjects(),
                    ],
                    'customer' => [
                        'name' => 'customer',
                        'type' => 'select',
                        'label' => 'Cliente',
                        'options' => $this->getCustomers(),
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
                    'rows' => collect($this->resource)->map(fn ($proposal) => [
                        'uuid' => $proposal->uuid,
                        'proposal_number' => $proposal->proposal_number,
                        'title' => $proposal->title,
                        'project' => $proposal->project?->name,
                        'client_name' => $proposal->client_name,
                        'total_value' => number_format((float) $proposal->total_value, 2, '.', ''),
                        'created_at' => $proposal->created_at?->toIso8601String(),
                    ])->values()->toArray(),
                ],
            ],
        ];
    }
}
