<?php

namespace App\Http\Controllers\Api\Budgets;

use App\Enums\AuditModelType;
use App\Http\Requests\Budgets\DestroyRequest;
use App\Models\Budget;
use App\Services\Audit\AuditLogger;
use Illuminate\Http\JsonResponse;

class DestroyController extends BudgetController
{
    public function __invoke(DestroyRequest $request, Budget $budget): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = auth('api')->user();

        $budget->items()->delete();
        $budget->delete();

        app(AuditLogger::class)->log(
            $user,
            AuditModelType::BUDGET,
            $budget->uuid,
            'deleted',
            'Remocao de estimativa',
            'Estimativa removida com sucesso.'
        );

        return response()->json([
            'status' => [
                'code' => 200,
                'text' => 'Estimativa removida com sucesso.',
            ],
        ]);
    }
}
