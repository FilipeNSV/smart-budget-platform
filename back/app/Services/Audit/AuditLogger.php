<?php

namespace App\Services\Audit;

use App\Enums\AuditModelType;
use App\Models\AuditLog;
use App\Models\User;
use BackedEnum;
use DateTimeInterface;

class AuditLogger
{
    public function log(
        User $actor,
        AuditModelType $modelType,
        string $modelUuid,
        string $event,
        string $title,
        string $description
    ): void {
        AuditLog::create([
            'user_actor_id' => $actor->id,
            'model_type' => $modelType,
            'model_uuid' => $modelUuid,
            'event' => $event,
            'title' => $title,
            'description' => $description,
        ]);
    }

    public function buildChangesDescription(array $before, array $after, array $labels = []): string
    {
        $changes = [];

        foreach ($after as $key => $newValue) {
            $oldValue = $before[$key] ?? null;

            // ✅ UPDATED: compare normalized string values to handle Enums and other complex types
            if ($this->stringify($oldValue) === $this->stringify($newValue)) {
                continue;
            }

            $label = $labels[$key] ?? $key;

            $changes[] = sprintf(
                '%s: "%s" → "%s"',
                $label,
                $this->stringify($oldValue),
                $this->stringify($newValue)
            );
        }

        return implode(' | ', $changes);
    }

    private function stringify(mixed $value): string
    {
        // ✅ ADDED: handle backed enums (e.g., UserRole)
        if ($value instanceof BackedEnum) {
            // If enum has getLabel(), prefer it for human-readable logs
            if (method_exists($value, 'getLabel')) {
                return (string) $value->getLabel();
            }

            return (string) $value->value;
        }

        // ✅ ADDED: handle pure enums (non-backed)
        if ($value instanceof \UnitEnum) {
            return method_exists($value, 'name') ? (string) $value->name : (string) $value;
        }

        if (is_bool($value)) {
            return $value ? 'Sim' : 'Não';
        }

        if ($value === null || $value === '') {
            return '-';
        }

        if ($value instanceof DateTimeInterface) {
            return $value->format('d/m/Y H:i');
        }

        return (string) $value;
    }
}
