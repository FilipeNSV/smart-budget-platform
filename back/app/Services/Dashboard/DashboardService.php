<?php

namespace App\Services\Dashboard;

use App\Models\Budget;
use App\Models\BudgetType;
use App\Models\Customer;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class DashboardService
{
    public function handle(array $filters = []): array
    {
        $budgetQuery = Budget::query()
            ->with(['project', 'type']);

        $this->applyBudgetFilters($budgetQuery, $filters);

        return [
            'filters' => [
                'start_date' => $filters['start_date'] ?? null,
                'end_date' => $filters['end_date'] ?? null,
                'project' => $filters['project'] ?? null,
                'budget_type' => $filters['budget_type'] ?? null,
            ],
            'kpis' => $this->getKpis(clone $budgetQuery),
            'charts' => [
                'budgets_per_month' => $this->getBudgetsPerMonth(clone $budgetQuery),
                'budget_amount_per_month' => $this->getBudgetAmountPerMonth(clone $budgetQuery),
                'budgets_by_budget_type' => $this->getBudgetsBybudgetType(clone $budgetQuery),
                'budgets_by_project' => $this->getBudgetsByProject(clone $budgetQuery),
            ],
            'rankings' => [
                'top_projects' => $this->getTopProjects(clone $budgetQuery),
                'top_budgets' => $this->getTopBudgets(clone $budgetQuery),
            ],
            'options' => [
                'projects' => $this->getProjectOptions(),
                'budget_types' => $this->getbudgetTypeOptions(),
            ],
        ];
    }

    /**
     * Introduced: apply dashboard filters to budgets query.
     */
    protected function applyBudgetFilters(Builder $query, array $filters): void
    {
        $query
            ->when(
                ! empty($filters['start_date']),
                fn (Builder $builder): Builder => $builder->whereDate('budgets.created_at', '>=', $filters['start_date'])
            )
            ->when(
                ! empty($filters['end_date']),
                fn (Builder $builder): Builder => $builder->whereDate('budgets.created_at', '<=', $filters['end_date'])
            )
            ->when(
                ! empty($filters['project']),
                fn (Builder $builder): Builder => $builder->whereHas(
                    'project',
                    fn (Builder $projectQuery): Builder => $projectQuery->where('uuid', $filters['project'])
                )
            )
            ->when(
                ! empty($filters['budget_type']),
                fn (Builder $builder): Builder => $builder->whereHas(
                    'type',
                    fn (Builder $budgetTypeQuery): Builder => $budgetTypeQuery->where('uuid', $filters['budget_type'])
                )
            );
    }

    /**
     * Introduced: build KPI cards data.
     */
    protected function getKpis(Builder $budgetQuery): array
    {
        $budgets = $budgetQuery->get([
            'id',
            'area',
            'direct_cost',
            'indirect_cost',
            'final_price',
        ]);

        $budgetsTotal = $budgets->count();
        $totalAmount = (float) $budgets->sum('final_price');
        $totalArea = (float) $budgets->sum('area');
        $totalCost = (float) $budgets->sum(
            fn (Budget $budget): float => (float) $budget->direct_cost + (float) $budget->indirect_cost
        );

        $averageTicket = $budgetsTotal > 0 ? $totalAmount / $budgetsTotal : 0;
        $averagePricePerSquareMeter = $totalArea > 0 ? $totalAmount / $totalArea : 0;
        $averageCostPerSquareMeter = $totalArea > 0 ? $totalCost / $totalArea : 0;
        $averageMargin = $totalAmount > 0 ? (($totalAmount - $totalCost) / $totalAmount) * 100 : 0;

        return [
            'users_total' => User::query()->where('is_admin', false)->count(),
            'users_active' => User::query()->where('is_active', true)->count(),
            'users_inactive' => User::query()->where('is_active', false)->count(),
            'clients_total' => Customer::query()->count(),
            'projects_total' => Project::query()->count(),
            'budgets_total' => $budgetsTotal,
            'budgets_total_amount' => round($totalAmount, 2),
            'average_ticket' => round($averageTicket, 2),
            'average_price_per_square_meter' => round($averagePricePerSquareMeter, 2),
            'average_cost_per_square_meter' => round($averageCostPerSquareMeter, 2),
            'average_margin' => round($averageMargin, 2),
        ];
    }

    /**
     * Introduced: total budgets grouped by month.
     */
    protected function getBudgetsPerMonth(Builder $query): array
    {
        return $query
            ->selectRaw("DATE_FORMAT(budgets.created_at, '%Y-%m') as label")
            ->selectRaw('COUNT(*) as total')
            ->groupBy('label')
            ->orderBy('label')
            ->get()
            ->map(fn ($item): array => [
                'label' => $item->label,
                'total' => (int) $item->total,
            ])
            ->values()
            ->all();
    }

    /**
     * Introduced: total budget amount grouped by month.
     */
    protected function getBudgetAmountPerMonth(Builder $query): array
    {
        return $query
            ->selectRaw("DATE_FORMAT(budgets.created_at, '%Y-%m') as label")
            ->selectRaw('SUM(budgets.final_price) as amount')
            ->groupBy('label')
            ->orderBy('label')
            ->get()
            ->map(fn ($item): array => [
                'label' => $item->label,
                'amount' => round((float) $item->amount, 2),
            ])
            ->values()
            ->all();
    }

    /**
     * Introduced: total budgets grouped by project type.
     */
    protected function getBudgetsBybudgetType(Builder $query): array
    {
        return $query
            ->join('projects', 'projects.id', '=', 'budgets.project_id')
            ->join('budget_types', 'budget_types.id', '=', 'budgets.budget_type_id')
            ->select('budget_types.name as label')
            ->selectRaw('COUNT(budgets.id) as total')
            ->groupBy('budget_types.name')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($item): array => [
                'label' => $item->label,
                'total' => (int) $item->total,
            ])
            ->values()
            ->all();
    }

    /**
     * Introduced: total budgets grouped by project.
     */
    protected function getBudgetsByProject(Builder $query): array
    {
        return $query
            ->join('projects', 'projects.id', '=', 'budgets.project_id')
            ->select('projects.name as label')
            ->selectRaw('COUNT(budgets.id) as total')
            ->groupBy('projects.name')
            ->orderByDesc('total')
            ->limit(10)
            ->get()
            ->map(fn ($item): array => [
                'label' => $item->label,
                'total' => (int) $item->total,
            ])
            ->values()
            ->all();
    }

    /**
     * Introduced: ranking of top projects by total amount.
     */
    protected function getTopProjects(Builder $query): array
    {
        return $query
            ->join('projects', 'projects.id', '=', 'budgets.project_id')
            ->select('projects.uuid', 'projects.name')
            ->selectRaw('COUNT(budgets.id) as budgets_total')
            ->selectRaw('SUM(budgets.final_price) as amount')
            ->groupBy('projects.id', 'projects.uuid', 'projects.name')
            ->orderByDesc('amount')
            ->limit(5)
            ->get()
            ->map(fn ($item): array => [
                'uuid' => $item->uuid,
                'name' => $item->name,
                'budgets_total' => (int) $item->budgets_total,
                'amount' => round((float) $item->amount, 2),
            ])
            ->values()
            ->all();
    }

    /**
     * Introduced: ranking of top budgets by final price.
     */
    protected function getTopBudgets(Builder $query): array
    {
        return $query
            ->with('project:id,name')
            ->orderByDesc('final_price')
            ->limit(5)
            ->get([
                'uuid',
                'project_id',
                'final_price',
                'direct_cost',
                'indirect_cost',
                'area',
            ])
            ->map(function (Budget $budget): array {
                $totalCost = (float) $budget->direct_cost + (float) $budget->indirect_cost;

                $margin = (float) $budget->final_price > 0
                    ? (((float) $budget->final_price - $totalCost) / (float) $budget->final_price) * 100
                    : 0;

                return [
                    'uuid' => $budget->uuid,
                    'project_name' => $budget->project?->name,
                    'final_price' => round((float) $budget->final_price, 2),
                    'area' => round((float) $budget->area, 2),
                    'margin' => round($margin, 2),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Introduced: filter options for projects select.
     */
    protected function getProjectOptions(): array
    {
        return Project::query()
            ->orderBy('name')
            ->get(['uuid', 'name'])
            ->map(fn (Project $project): array => [
                'label' => $project->name,
                'value' => $project->uuid,
            ])
            ->values()
            ->all();
    }

    /**
     * Introduced: filter options for project types select.
     */
    protected function getbudgetTypeOptions(): array
    {
        return BudgetType::query()
            ->orderBy('name')
            ->get(['uuid', 'name'])
            ->map(fn (BudgetType $budgetType): array => [
                'label' => $budgetType->name,
                'value' => $budgetType->uuid,
            ])
            ->values()
            ->all();
    }
}
