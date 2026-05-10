<?php

namespace App\Enums;

use App\Traits\EnumHelper;

enum TaxRegime: string
{
    use EnumHelper;

    case SIMPLES_NATIONAL = 'simples_national';
    case PRESUMED_PROFIT = 'presumed_profit';
    case ACTUAL_PROFT = 'actual_profit';

    /**
     * Retorna o label traduzido do enum
     */
    public function getLabel(): string
    {
        if (app()->getLocale() === 'en') {
            return match ($this) {
                self::SIMPLES_NATIONAL => 'Simples National',
                self::PRESUMED_PROFIT => 'Presumed Profit',
                self::ACTUAL_PROFT => 'Actual Profit',
            };
        }

        return __('tax_regimes.'.$this->value) ?? $this->value;
    }
}
