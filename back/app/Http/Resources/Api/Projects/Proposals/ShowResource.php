<?php

namespace App\Http\Resources\Api\Projects\Proposals;

class ShowResource extends ProposalResource
{
    public function toArray($request): array
    {
        $proposal = $this->resource;
        $subtotal = round((float) $proposal->items->sum('total_price'), 2);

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
                'proposal_number' => [
                    'name' => 'proposal_number',
                    'type' => 'text',
                    'label' => 'Numero',
                    'disabled' => true,
                ],
                'title' => [
                    'name' => 'title',
                    'type' => 'text',
                    'label' => 'Titulo',
                    'required' => true,
                ],
                'client_name' => [
                    'name' => 'client_name',
                    'type' => 'text',
                    'label' => 'Cliente',
                    'required' => true,
                ],
                'issue_date' => [
                    'name' => 'issue_date',
                    'type' => 'date',
                    'label' => 'Emissao',
                ],
                'validity_days' => [
                    'name' => 'validity_days',
                    'type' => 'number',
                    'label' => 'Validade (dias)',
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
                'additional_information' => [
                    'name' => 'additional_information',
                    'type' => 'textarea',
                    'label' => 'Notas',
                ],
                'items' => [
                    'name' => 'items',
                    'type' => 'repeater',
                    'label' => 'Itens',
                    'fields' => $this->itemFields(true),
                ],
                'created_at' => [
                    'name' => 'created_at',
                    'type' => 'datetime',
                    'label' => 'Criado em',
                    'disabled' => true,
                ],
            ],
            'result' => [
                'uuid' => $proposal->uuid,
                'project' => $proposal->project?->uuid,
                'proposal_number' => $proposal->proposal_number,
                'title' => $proposal->title,
                'client_name' => $proposal->client_name,
                'issue_date' => $proposal->issue_date?->toDateString(),
                'validity_days' => $proposal->validity_days,
                'simple_adjustment' => number_format((float) $proposal->simple_adjustment, 2, '.', ''),
                'subtotal' => number_format($subtotal, 2, '.', ''),
                'total' => number_format((float) $proposal->total_value, 2, '.', ''),
                'additional_information' => $proposal->additional_information,
                'created_at' => $proposal->created_at?->toIso8601String(),
                'items' => $proposal->items->map(fn ($item) => [
                    'description' => $item->description,
                    'unit' => $item->unit,
                    'quantity' => number_format((float) $item->quantity, 4, '.', ''),
                    'unit_price' => number_format((float) $item->unit_price, 4, '.', ''),
                    'subtotal' => number_format((float) $item->total_price, 2, '.', ''),
                ])->values()->toArray(),
            ],
        ];
    }
}
