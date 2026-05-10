<?php

namespace App\Enums;

use App\Traits\EnumHelper;

enum BudgetStatus: string
{
    use EnumHelper;

    case DRAFT = 'draft';
    case FINALIZED = 'finalized';
    case CANCELED = 'canceled';

    public function getLabel(): string
    {
        if (app()->getLocale() === 'en') {
            return ucfirst($this->value);
        }

        return __('budget_statuses.'.$this->value) ?? $this->value;
    }
}
