<?php

namespace App\Http\Resources\Api\Projects\Proposals;

use App\Models\Project;

class CreateResource extends ProposalResource
{
    public function toArray($request): array
    {
        /** @var Project $project */
        $project = $this->resource;
        $customer = $project->customer;
        $items = $this->buildInitialItems($project);
        $subtotal = round((float) collect($items)->sum('subtotal'), 2);

        return [
            'status' => $this->status,
            'fields' => [
                'project' => [
                    'name' => 'project',
                    'type' => 'select',
                    'label' => 'Projeto',
                    'options' => $this->getProjects(),
                    'required' => true,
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
                'additional_information' => [
                    'name' => 'additional_information',
                    'type' => 'textarea',
                    'label' => 'Notas',
                ],
                'items' => [
                    'name' => 'items',
                    'type' => 'repeater',
                    'label' => 'Itens',
                    'fields' => $this->itemFields(),
                ],
            ],
            'result' => [
                'project' => $project->uuid,
                'proposal_number' => null,
                'title' => $project->name.' Quote',
                'client_name' => $customer?->name,
                'issue_date' => now()->toDateString(),
                'validity_days' => 15,
                'simple_adjustment' => '0.00',
                'subtotal' => number_format($subtotal, 2, '.', ''),
                'total' => number_format($subtotal, 2, '.', ''),
                'additional_information' => null,
                'items' => $items,
            ],
        ];
    }
}
