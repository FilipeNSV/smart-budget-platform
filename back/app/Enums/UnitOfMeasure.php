<?php

namespace App\Enums;

use App\Traits\EnumHelper;

enum UnitOfMeasure: string
{
    use EnumHelper;

    case SQUARE_METER = 'square_meter';
    case UNIT = 'unit';
    case UN = 'UN';
    case LITER = 'liter';
    case ROLL = 'roll';
    case METER = 'meter';
    case DAY = 'day';

    /**
     * Retorna o label traduzido do enum
     */
    public function getLabel(): string
    {
        if (app()->getLocale() === 'en') {
            return match ($this) {
                self::SQUARE_METER => 'Square meter',
                self::UNIT => 'Unit',
                self::UN => 'UN',
                self::LITER => 'Liter',
                self::ROLL => 'Roll',
                self::METER => 'Meter',
                self::DAY => 'Day',
            };
        }

        return __('unit_of_measures.'.$this->value) ?? $this->value;
    }
}
