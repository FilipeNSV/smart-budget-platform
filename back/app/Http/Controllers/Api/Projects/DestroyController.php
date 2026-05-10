<?php

namespace App\Http\Controllers\Api\Projects;

use App\Enums\AuditModelType;
use App\Http\Requests\Projects\DestroyRequest;
use App\Models\Project;
use App\Services\Audit\AuditLogger;
use Illuminate\Http\JsonResponse;

class DestroyController extends ProjectController
{
    public function __invoke(DestroyRequest $request, Project $project): JsonResponse
    {
        $project->delete();

        app(AuditLogger::class)->log(
            auth('api')->user(),
            AuditModelType::PROJECT,
            $project->uuid,
            'deleted',
            'Remoção de projeto',
            'Projeto removido com sucesso.'
        );

        return response()->json([
            'status' => [
                'code' => 200,
                'text' => 'Projeto removido com sucesso.',
            ],
        ]);
    }
}
