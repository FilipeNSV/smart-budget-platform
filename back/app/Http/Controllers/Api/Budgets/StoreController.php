<?php

namespace App\Http\Controllers\Api\Budgets;

use App\Enums\AuditModelType;
use App\Enums\BudgetStatus;
use App\Http\Requests\Budgets\StoreRequest;
use App\Http\Resources\Api\Budgets\ShowResource;
use App\Models\Budget;
use App\Services\Audit\AuditLogger;
use App\Services\Estimates\EstimateCalculator;
use Illuminate\Support\Facades\DB;

class StoreController extends BudgetController
{
    public function __invoke(StoreRequest $request, EstimateCalculator $calculator): ShowResource
    {
        $data = $request->validated();

        /** @var \App\Models\User $user */
        $user = auth('api')->user();

        $project = $this->resolveProject($data['project'], (int) $user->company_id);
        $budgetTypeId = $this->resolveBudgetTypeId($data['budget_type'] ?? null);

        $items = $calculator->normalizeItems($data['items']);
        $summary = $calculator->summarize($items, (float) ($data['simple_adjustment'] ?? 0));

        /** @var Budget $budget */
        $budget = DB::transaction(function () use ($user, $project, $budgetTypeId, $items, $summary, $data) {
            $budget = Budget::create([
                'project_id' => $project?->id,
                'budget_type_id' => $budgetTypeId,
                'area' => $summary['quantity_total'],
                'area_to_buy' => $summary['quantity_total'],
                'losses' => 0,
                'optimization' => 0,
                'direct_cost' => $summary['subtotal'],
                'indirect_cost' => $summary['simple_adjustment'],
                'unit_price' => $summary['average_unit_price'],
                'final_price' => $summary['total'],
                'status' => $data['status'] ?? BudgetStatus::DRAFT->value,
                'company_id' => $user->company_id,
            ]);

            foreach ($items as $item) {
                $budget->items()->create([
                    'group_key' => 'estimate',
                    'code' => null,
                    'description' => $item['description'],
                    'unit' => $item['unit'],
                    'unit_cost' => $item['unit_price'],
                    'rate' => 0,
                    'quantity' => $item['quantity'],
                    'total' => $item['subtotal'],
                    'is_manual' => true,
                    'sort_order' => $item['sort_order'],
                ]);
            }

            app(AuditLogger::class)->log(
                $user,
                AuditModelType::BUDGET,
                $budget->uuid,
                'created',
                'Criacao de estimativa',
                'Estimativa criada com sucesso.'
            );

            return $budget;
        });

        return ShowResource::make($budget->load(['project', 'type', 'items']));
    }
}
