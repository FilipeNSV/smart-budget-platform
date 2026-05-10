<?php

namespace App\Http\Requests\Customers;

use App\Enums\ResourceUserPermissions;
use App\Traits\AuthorizesPermissions;
use Illuminate\Foundation\Http\FormRequest;

class CustomerRequest extends FormRequest
{
    use AuthorizesPermissions;

    /**
     * Helper padrão para autorizar ações
     */
    protected function authorizeAction(string $action): bool
    {
        return $this->authorizePermission(ResourceUserPermissions::USERS->value, $action);
    }
}
