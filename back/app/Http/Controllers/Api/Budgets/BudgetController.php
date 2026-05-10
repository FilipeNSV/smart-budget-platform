<?php

namespace App\Http\Controllers\Api\Budgets;

use App\Enums\ResourceUserPermissions;
use App\Http\Controllers\Api\ApiController;
use App\Models\BudgetType;
use App\Models\Project;
use App\Models\User;

class BudgetController extends ApiController
{
    protected function getUserPermissions(): array
    {
        /** @var User|null $user */
        $user = request()->user('api');

        if (! $user) {
            return [];
        }

        return $user->permissionsMap(ResourceUserPermissions::BUDGETS->value);
    }

    protected function resolveProject(?string $projectUuid, int $companyId): ?Project
    {
        if (! $projectUuid) {
            return null;
        }

        return Project::query()
            ->where('uuid', $projectUuid)
            ->where('company_id', $companyId)
            ->first();
    }

    protected function resolveBudgetTypeId(?string $budgetTypeUuid): ?int
    {
        if (! $budgetTypeUuid) {
            return BudgetType::query()->orderBy('id')->value('id');
        }

        return BudgetType::query()
            ->where('uuid', $budgetTypeUuid)
            ->value('id');
    }
}
