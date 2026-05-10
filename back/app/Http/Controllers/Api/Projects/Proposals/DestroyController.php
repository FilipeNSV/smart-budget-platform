<?php

namespace App\Http\Controllers\Api\Projects\Proposals;

use App\Enums\AuditModelType;
use App\Http\Requests\Projects\Proposals\DestroyRequest;
use App\Models\ProjectProposal;
use App\Services\Audit\AuditLogger;
use Illuminate\Http\JsonResponse;

class DestroyController extends ProposalController
{
    public function __invoke(DestroyRequest $request, ProjectProposal $proposal): JsonResponse
    {
        $proposal->delete();

        app(AuditLogger::class)->log(
            auth('api')->user(),
            AuditModelType::PROJECT,
            $proposal->project->uuid,
            'deleted',
            'Remocao de cotacao',
            'Cotacao removida com sucesso.'
        );

        return response()->json([
            'status' => [
                'code' => 200,
                'text' => 'Cotacao removida com sucesso.',
            ],
        ]);
    }
}
