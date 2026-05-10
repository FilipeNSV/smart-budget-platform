<?php

namespace App\Http\Requests\Budgets;

use App\Enums\ResourceUserPermissions;
use App\Traits\AuthorizesPermissions;
use Illuminate\Foundation\Http\FormRequest;

class BudgetRequest extends FormRequest
{
    use AuthorizesPermissions;

    protected function authorizeAction(string $action): bool
    {
        return $this->authorizePermission(ResourceUserPermissions::BUDGETS->value, $action);
    }
}
