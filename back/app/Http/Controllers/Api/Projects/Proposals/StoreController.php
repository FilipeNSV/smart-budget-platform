<?php

namespace App\Http\Controllers\Api\Projects\Proposals;

use App\Enums\AuditModelType;
use App\Http\Requests\Projects\Proposals\StoreRequest;
use App\Http\Resources\Api\Projects\Proposals\ShowResource;
use App\Models\Project;
use App\Models\ProjectProposal;
use App\Models\ProjectProposalItem;
use App\Services\Audit\AuditLogger;
use App\Services\Estimates\EstimateCalculator;
use Illuminate\Support\Str;

class StoreController extends ProposalController
{
    public function __invoke(StoreRequest $request, EstimateCalculator $calculator): ShowResource
    {
        $data = $request->validated();

        $project = Project::query()
            ->where('uuid', $data['project'])
            ->firstOrFail();

        $items = $calculator->normalizeItems($data['items']);
        $summary = $calculator->summarize($items, (float) ($data['simple_adjustment'] ?? 0));

        $proposal = ProjectProposal::create([
            'project_id' => $project->id,
            'proposal_number' => $this->getNextProposalNumber(),
            'title' => $data['title'],
            'client_name' => $data['client_name'],
            'issue_date' => $data['issue_date'] ?? null,
            'validity_days' => $data['validity_days'] ?? null,
            'additional_information' => $data['additional_information'] ?? null,
            'simple_adjustment' => $summary['simple_adjustment'],
            'total_value' => $summary['total'],
            'version' => $this->getNextVersion($project->id),
        ]);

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

        app(AuditLogger::class)->log(
            auth('api')->user(),
            AuditModelType::PROJECT,
            $project->uuid,
            'created',
            'Criacao de cotacao',
            'Cotacao criada com sucesso.'
        );

        return ShowResource::make($proposal->load(['project', 'items']));
    }

    private function getNextProposalNumber(): string
    {
        return (string) (((int) ProjectProposal::query()->max('proposal_number')) + 1);
    }

    private function getNextVersion(int $projectId): int
    {
        return ((int) ProjectProposal::query()
            ->where('project_id', $projectId)
            ->max('version')) + 1;
    }
}
