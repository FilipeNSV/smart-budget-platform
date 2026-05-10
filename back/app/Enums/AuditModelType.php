<?php

namespace App\Enums;

enum AuditModelType: string
{
    case USER = 'user';
    case COMPANY = 'company';
    case CUSTOMER = 'customer';
    case PROJECT = 'project';
    case BUDGET_TYPE = 'budget_type';
    case BUDGET = 'budget';

    public function getModelClass(): string
    {
        return match ($this) {
            self::USER => \App\Models\User::class,
            self::COMPANY => \App\Models\Company::class,
            self::CUSTOMER => \App\Models\Customer::class,
            self::PROJECT => \App\Models\Project::class,
            self::BUDGET_TYPE => \App\Models\BudgetType::class,
            self::BUDGET => \App\Models\Budget::class,
        };
    }
}
