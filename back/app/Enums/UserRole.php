<?php

namespace App\Enums;

use App\Traits\EnumHelper;

enum UserRole: string
{
    use EnumHelper;

    case ADMIN = 'admin';
    case MANAGER = 'manager';
    case LEADER = 'leader';
    case EMPLOYEE = 'employee';

    /**
     * Retorna o label traduzido do enum
     */
    public function getLabel(): string
    {
        if (app()->getLocale() === 'en') {
            return ucfirst($this->value);
        }

        return __('user_roles.'.$this->value) ?? $this->value;
    }
}
