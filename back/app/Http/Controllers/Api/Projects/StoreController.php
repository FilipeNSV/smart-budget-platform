<?php

namespace App\Http\Controllers\Api\Projects;

use App\Enums\AuditModelType;
use App\Http\Requests\Projects\StoreRequest;
use App\Http\Resources\Api\Projects\ShowResource;
use App\Models\Customer;
use App\Models\Project;
use App\Services\Audit\AuditLogger;

class StoreController extends ProjectController
{
    public function __invoke(StoreRequest $request): ShowResource
    {
        $data = $request->validated();

        if (empty($data['company_id'])) {
            $data['company_id'] = auth('api')->user()->company_id;
        }

        $data['customer_id'] = Customer::where('uuid', $data['customer'])->value('id');
        unset($data['customer']);

        $project = Project::create($data);

        app(AuditLogger::class)->log(
            auth('api')->user(),
            AuditModelType::PROJECT,
            $project->uuid,
            'created',
            'Criação de projeto',
            'Projeto criado com sucesso.'
        );

        return ShowResource::make($project->load(['customer']));
    }
}
