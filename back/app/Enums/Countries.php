<?php

namespace App\Enums;

use App\Traits\EnumHelper;

enum Countries: string
{
    use EnumHelper;

    case BRAZIL = 'brazil';

    /**
     * Retorna o label traduzido do enum
     */
    public function getLabel(): string
    {
        if (app()->getLocale() === 'en') {
            return ucfirst($this->value);
        }

        return __('countries.'.$this->value) ?? $this->value;
    }
}
