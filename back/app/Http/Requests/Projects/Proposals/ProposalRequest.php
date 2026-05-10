<?php

namespace App\Http\Requests\Projects\Proposals;

use App\Enums\ResourceUserPermissions;
use App\Traits\AuthorizesPermissions;
use Illuminate\Foundation\Http\FormRequest;

class ProposalRequest extends FormRequest
{
    use AuthorizesPermissions;

    /**
     * Helper padrão para autorizar ações
     */
    protected function authorizeAction(string $action): bool
    {
        return $this->authorizePermission(ResourceUserPermissions::PROJECT_PROPOSALS->value, $action);
    }
}
