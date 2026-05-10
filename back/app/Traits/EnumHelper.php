<?php

namespace App\Traits;

trait EnumHelper
{
    /**
     * Retorna array de arrays [{value, label}]
     */
    public static function options(?array $exclude = null): array
    {
        $cases = collect(self::cases());

        if ($exclude) {
            $cases = $cases->reject(function ($case) use ($exclude) {
                return in_array($case->value, $exclude, true) || in_array($case->name, $exclude, true);
            });
        }

        return $cases
            ->map(fn ($case) => [
                'value' => $case->value,
                'label' => $case->getLabel(),
            ])
            ->values()
            ->toArray();
    }
}
