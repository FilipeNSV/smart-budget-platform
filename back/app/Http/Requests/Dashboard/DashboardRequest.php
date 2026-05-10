<?php

namespace App\Http\Requests\Dashboard;

use App\Enums\ResourceUserPermissions;
use App\Traits\AuthorizesPermissions;
use Illuminate\Foundation\Http\FormRequest;

class DashboardRequest extends FormRequest
{
    use AuthorizesPermissions;

    /**
     * Helper padrão para autorizar ações
     */
    protected function authorizeAction(string $action): bool
    {
        return $this->authorizePermission(ResourceUserPermissions::DASHBOARD->value, $action);
    }
}
