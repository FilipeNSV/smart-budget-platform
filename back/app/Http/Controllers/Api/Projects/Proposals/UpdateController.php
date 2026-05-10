<?php

namespace App\Http\Controllers\Api\Projects\Proposals;

use App\Enums\AuditModelType;
use App\Http\Requests\Projects\Proposals\UpdateRequest;
use App\Http\Resources\Api\Projects\Proposals\ShowResource;
use App\Models\Project;
use App\Models\ProjectProposal;
use App\Models\ProjectProposalItem;
use App\Services\Audit\AuditLogger;
use App\Services\Estimates\EstimateCalculator;
use Illuminate\Support\Str;

class UpdateController extends ProposalController
{
    public function __invoke(
        UpdateRequest $request,
        ProjectProposal $proposal,
        AuditLogger $audit,
        EstimateCalculator $calculator
    ): ShowResource {
        $data = $request->validated();

        $project = Project::query()->where('uuid', $data['project'])->firstOrFail();
        $items = $calculator->normalizeItems($data['items']);
        $summary = $calculator->summarize($items, (float) ($data['simple_adjustment'] ?? 0));

        $before = [
            'title' => $proposal->title,
            'client_name' => $proposal->client_name,
            'issue_date' => optional($proposal->issue_date)->toDateString(),
            'validity_days' => $proposal->validity_days,
            'simple_adjustment' => (float) ($proposal->simple_adjustment ?? 0),
            'total_value' => (float) $proposal->total_value,
        ];

        $proposal->update([
            'project_id' => $project->id,
            'title' => $data['title'],
            'client_name' => $data['client_name'],
            'issue_date' => $data['issue_date'] ?? null,
            'validity_days' => $data['validity_days'] ?? null,
            'additional_information' => $data['additional_information'] ?? null,
            'simple_adjustment' => $summary['simple_adjustment'],
            'total_value' => $summary['total'],
        ]);

        $proposal->items()->delete();

        foreach ($items as $item) {
            ProjectProposalItem::create([
                'uuid' => (string) Str::uuid(),
                'project_proposal_id' => $proposal->id,
                'group_key' => 'quote',
                'code' => null,
                'description' => $item['description'],
                'unit' => $item['unit'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => $item['subtotal'],
                'sort_order' => $item['sort_order'],
            ]);
        }

        $proposal->refresh();

        $after = [
            'title' => $proposal->title,
            'client_name' => $proposal->client_name,
            'issue_date' => optional($proposal->issue_date)->toDateString(),
            'validity_days' => $proposal->validity_days,
            'simple_adjustment' => (float) ($proposal->simple_adjustment ?? 0),
            'total_value' => (float) $proposal->total_value,
        ];

        $description = $audit->buildChangesDescription($before, $after, [
            'title' => 'Titulo',
            'client_name' => 'Cliente',
            'issue_date' => 'Emissao',
            'validity_days' => 'Validade',
            'simple_adjustment' => 'Ajuste simples',
            'total_value' => 'Total',
        ]);

        $audit->log(
            auth('api')->user(),
            AuditModelType::PROJECT,
            $proposal->project->uuid,
            'updated',
            'Atualizacao de cotacao',
            $description !== '' ? $description : 'Cotacao atualizada com sucesso.'
        );

        return ShowResource::make($proposal->load(['project', 'items']));
    }
}
