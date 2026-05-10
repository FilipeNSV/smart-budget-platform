<?php

namespace App\Enums;

use App\Traits\EnumHelper;

enum BudgetGroupKey: string
{
    use EnumHelper;

    case MATERIAL = 'material';
    case LABOR = 'labor';
    case COMPLEMENTARY_COSTS = 'complementary_costs';
    case INDIRECT = 'indirect';

    public function getLabel(): string
    {
        if (app()->getLocale() === 'en') {
            return ucfirst($this->value);
        }

        return __('budget_group_keys.'.$this->value) ?? $this->value;
    }
}
