<?php

namespace App\Enums;

use App\Traits\EnumHelper;

enum ResourceUserPermissions: string
{
    use EnumHelper;

    case PERMISSIONS = 'permissions';
    case USERS = 'users';
    case CUSTOMERS = 'customers';
    case DASHBOARD = 'dashboard';
    case PROJECTS = 'projects';
    case PROJECT_PROPOSALS = 'project_proposals';
    case BUDGETS = 'budgets';
    case LOGS = 'logs';

    public function getLabel(): string
    {
        $translation = __('user_permissions.'.$this->value);

        if ($translation !== 'user_permissions.'.$this->value) {
            return $translation;
        }

        return str($this->value)->replace('_', ' ')->title()->toString();
    }
}
