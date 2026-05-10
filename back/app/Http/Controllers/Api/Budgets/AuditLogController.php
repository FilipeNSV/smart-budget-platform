<?php

namespace App\Http\Controllers\Api\Budgets;

use App\Http\Requests\Budgets\ShowRequest;
use App\Http\Resources\Api\Budgets\AuditLogResource;
use App\Models\Budget;

class AuditLogController extends BudgetController
{
    public function __invoke(ShowRequest $request, Budget $budget): AuditLogResource
    {
        $logs = $budget->auditLogs()
            ->with('actor:id,name')
            ->latest()
            ->get();

        return AuditLogResource::make($logs);
    }
}
