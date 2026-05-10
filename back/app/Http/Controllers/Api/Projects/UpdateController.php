<?php

namespace App\Http\Controllers\Api\Projects;

use App\Enums\AuditModelType;
use App\Http\Requests\Projects\UpdateRequest;
use App\Http\Resources\Api\Projects\ShowResource;
use App\Models\Customer;
use App\Models\Project;
use App\Services\Audit\AuditLogger;

class UpdateController extends ProjectController
{
    protected array $logLabels = [
        'name' => 'Nome',
        'description' => 'Descricao',
        'customer_id' => 'Cliente',
        'company_id' => 'Empresa',
    ];

    public function __invoke(UpdateRequest $request, Project $project, AuditLogger $audit): ShowResource
    {
        $data = $request->validated();

        $data['customer_id'] = Customer::where('uuid', $data['customer'])->value('id');
        unset($data['customer']);

        $before = $project->only(array_keys($this->logLabels));

        $project->update($data);

        $after = $project->fresh()->only(array_keys($this->logLabels));

        $description = $audit->buildChangesDescription($before, $after, $this->logLabels);

        $audit->log(
            auth('api')->user(),
            AuditModelType::PROJECT,
            $project->uuid,
            'updated',
            'Atualizacao de projeto',
            $description !== '' ? $description : 'Projeto atualizado com sucesso.'
        );

        return ShowResource::make($project->fresh()->load(['customer']));
    }
}
