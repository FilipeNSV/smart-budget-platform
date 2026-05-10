<?php

namespace App\Http\Controllers\Api\Budgets;

use App\Enums\AuditModelType;
use App\Http\Requests\Budgets\UpdateRequest;
use App\Http\Resources\Api\Budgets\ShowResource;
use App\Models\Budget;
use App\Services\Audit\AuditLogger;
use App\Services\Estimates\EstimateCalculator;
use Illuminate\Support\Facades\DB;

class UpdateController extends BudgetController
{
    public function __invoke(
        UpdateRequest $request,
        Budget $budget,
        AuditLogger $audit,
        EstimateCalculator $calculator
    ): ShowResource {
        $data = $request->validated();

        /** @var \App\Models\User $user */
        $user = auth('api')->user();

        $project = $this->resolveProject($data['project'], (int) $user->company_id);
        $budgetTypeId = $this->resolveBudgetTypeId($data['budget_type'] ?? null);

        $items = $calculator->normalizeItems($data['items']);
        $summary = $calculator->summarize($items, (float) ($data['simple_adjustment'] ?? 0));

        DB::transaction(function () use ($budget, $project, $budgetTypeId, $data, $items, $summary, $audit, $user) {
            $before = [
                'project_id' => $budget->project?->uuid,
                'status' => $budget->status?->value ?? $budget->status,
                'subtotal' => (float) $budget->direct_cost,
                'simple_adjustment' => (float) $budget->indirect_cost,
                'total' => (float) $budget->final_price,
            ];

            $budget->update([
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
                'status' => $data['status'],
            ]);

            $budget->items()->delete();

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

            $budget->refresh();

            $after = [
                'project_id' => $budget->project?->uuid,
                'status' => $budget->status?->value ?? $budget->status,
                'subtotal' => (float) $budget->direct_cost,
                'simple_adjustment' => (float) $budget->indirect_cost,
                'total' => (float) $budget->final_price,
            ];

            $description = $audit->buildChangesDescription($before, $after, [
                'project_id' => 'Projeto',
                'status' => 'Status',
                'subtotal' => 'Subtotal',
                'simple_adjustment' => 'Ajuste simples',
                'total' => 'Total',
            ]);

            $audit->log(
                $user,
                AuditModelType::BUDGET,
                $budget->uuid,
                'updated',
                'Atualizacao de estimativa',
                $description !== '' ? $description : 'Estimativa atualizada com sucesso.'
            );
        });

        return ShowResource::make($budget->fresh()->load(['project', 'type', 'items']));
    }
}
