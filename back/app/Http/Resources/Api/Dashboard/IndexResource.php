<?php

namespace App\Http\Resources\Api\Dashboard;

class IndexResource extends DashboardResource
{
    public function toArray($request): array
    {
        return [
            'status' => $this->status,
            'fields' => $this->fields(),
            'result' => $this->result(),
        ];
    }

    private function fields(): array
    {
        return [
            'filters' => [
                'start_date' => [
                    'name' => 'start_date',
                    'type' => 'date',
                    'label' => 'Data inicial',
                ],
                'end_date' => [
                    'name' => 'end_date',
                    'type' => 'date',
                    'label' => 'Data final',
                ],
                'budget_type' => [
                    'name' => 'budget_type',
                    'type' => 'select',
                    'label' => 'Categoria da estimativa',
                    'options' => $this->getBudgetTypes(),
                ],
            ],
            'sections' => [
                'kpis' => [
                    'label' => 'Indicadores',
                ],
                'charts' => [
                    'label' => 'Graficos',
                ],
                'rankings' => [
                    'label' => 'Rankings',
                ],
            ],
        ];
    }

    private function result(): array
    {
        return [
            'filters' => [
                'start_date' => $this->resource['filters']['start_date'] ?? null,
                'end_date' => $this->resource['filters']['end_date'] ?? null,
            ],
            'kpis' => [
                [
                    'key' => 'users_total',
                    'label' => 'Total de usuarios',
                    'value' => $this->resource['kpis']['users_total'] ?? 0,
                ],
                [
                    'key' => 'users_active',
                    'label' => 'Usuarios ativos',
                    'value' => $this->resource['kpis']['users_active'] ?? 0,
                ],
                [
                    'key' => 'users_inactive',
                    'label' => 'Usuarios inativos',
                    'value' => $this->resource['kpis']['users_inactive'] ?? 0,
                ],
                [
                    'key' => 'clients_total',
                    'label' => 'Total de clientes',
                    'value' => $this->resource['kpis']['clients_total'] ?? 0,
                ],
                [
                    'key' => 'projects_total',
                    'label' => 'Total de projetos',
                    'value' => $this->resource['kpis']['projects_total'] ?? 0,
                ],
                [
                    'key' => 'budgets_total',
                    'label' => 'Total de estimativas',
                    'value' => $this->resource['kpis']['budgets_total'] ?? 0,
                ],
                [
                    'key' => 'budgets_total_amount',
                    'label' => 'Valor total estimado',
                    'value' => $this->resource['kpis']['budgets_total_amount'] ?? 0,
                    'type' => 'currency',
                ],
                [
                    'key' => 'average_ticket',
                    'label' => 'Ticket medio',
                    'value' => $this->resource['kpis']['average_ticket'] ?? 0,
                    'type' => 'currency',
                ],
                [
                    'key' => 'average_price_per_square_meter',
                    'label' => 'Preco medio por unidade',
                    'value' => $this->resource['kpis']['average_price_per_square_meter'] ?? 0,
                    'type' => 'currency_per_square_meter',
                ],
                [
                    'key' => 'average_cost_per_square_meter',
                    'label' => 'Custo medio por unidade',
                    'value' => $this->resource['kpis']['average_cost_per_square_meter'] ?? 0,
                    'type' => 'currency_per_square_meter',
                ],
                [
                    'key' => 'average_margin',
                    'label' => 'Margem media',
                    'value' => $this->resource['kpis']['average_margin'] ?? 0,
                    'type' => 'percentage',
                ],
            ],
            'charts' => [
                'budgets_per_month' => [
                    'label' => 'Estimativas por mes',
                    'type' => 'line',
                    'data' => $this->resource['charts']['budgets_per_month'] ?? [],
                ],
                'budget_amount_per_month' => [
                    'label' => 'Valor estimado por mes',
                    'type' => 'bar',
                    'data' => $this->resource['charts']['budget_amount_per_month'] ?? [],
                ],
                'budgets_by_budget_type' => [
                    'label' => 'Estimativas por categoria',
                    'type' => 'donut',
                    'data' => $this->resource['charts']['budgets_by_budget_type'] ?? [],
                ],
                'budgets_by_project' => [
                    'label' => 'Estimativas por projeto',
                    'type' => 'bar_horizontal',
                    'data' => $this->resource['charts']['budgets_by_project'] ?? [],
                ],
            ],
            'rankings' => [
                'top_projects' => [
                    'label' => 'Top projetos',
                    'headers' => [
                        ['key' => 'name', 'label' => 'Projeto'],
                        ['key' => 'budgets_total', 'label' => 'Estimativas'],
                        ['key' => 'amount', 'label' => 'Valor'],
                    ],
                    'rows' => $this->resource['rankings']['top_projects'] ?? [],
                ],
                'top_budgets' => [
                    'label' => 'Top estimativas',
                    'headers' => [
                        ['key' => 'project_name', 'label' => 'Projeto'],
                        ['key' => 'final_price', 'label' => 'Valor'],
                        ['key' => 'area', 'label' => 'Quantidade total'],
                        ['key' => 'margin', 'label' => 'Margem'],
                    ],
                    'rows' => $this->resource['rankings']['top_budgets'] ?? [],
                ],
            ],
        ];
    }
}
