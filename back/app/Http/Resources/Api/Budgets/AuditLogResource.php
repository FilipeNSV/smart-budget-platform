<?php

namespace App\Http\Resources\Api\Budgets;

class AuditLogResource extends BudgetResource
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
            'table' => [
                'headers' => [
                    ['key' => 'created_at', 'label' => 'Data'],
                    ['key' => 'title', 'label' => 'Título'],
                    ['key' => 'event', 'label' => 'Evento'],
                    ['key' => 'description', 'label' => 'Descrição'],
                    ['key' => 'actor', 'label' => 'Usuário'],
                ],
            ],
        ];
    }

    private function result(): array
    {
        $rows = [];

        foreach ($this->resource as $log) {
            $rows[] = [
                'uuid' => $log->uuid,
                'created_at' => $log->created_at?->toIso8601String(),
                'title' => $log->title,
                'event' => $log->event,
                'description' => $log->description,
                'actor' => $log->actor?->name,
            ];
        }

        return [
            'table' => [
                'rows' => $rows,
            ],
        ];
    }
}
