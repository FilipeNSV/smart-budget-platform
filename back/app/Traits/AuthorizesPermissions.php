<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

trait AuthorizesPermissions
{
    /**
     * Autoriza ação em um recurso
     *
     * @param  string  $resource  Ex: users, appointments, customers
     * @param  string  $action  index|create|show|edit|delete
     */
    protected function authorizePermission(string $resource, string $action): bool
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user || ! $user->isActive()) {
            return false;
        }

        // 🔓 Admin global (ex: acesso total ao sistema)
        if ($user->isAdmin()) {
            return true;
        }

        // Normaliza ação (segurança)
        $action = $this->normalizeAction($action);

        if (! $action) {
            return false;
        }

        // Busca permissão explícita
        return $this->hasPermission($user, $resource, $action);
    }

    /**
     * Normaliza ações aceitas
     */
    protected function normalizeAction(string $action): ?string
    {
        return match ($action) {
            'create', 'index', 'show', 'edit', 'delete' => $action,
            default => null,
        };
    }

    /**
     * Verifica permissão no banco
     */
    protected function hasPermission(User $user, string $resource, string $action): bool
    {
        $permission = $user->permissions?->firstWhere('resource', $resource);

        if (! $permission) {
            return false;
        }

        $column = 'can_'.$action;

        return $permission->{$column} === true;
    }
}
