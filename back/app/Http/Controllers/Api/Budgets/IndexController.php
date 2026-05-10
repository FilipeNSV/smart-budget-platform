<?php

namespace App\Http\Controllers\Api\Budgets;

use App\Filters\BudgetFilter;
use App\Http\Requests\Budgets\IndexRequest;
use App\Http\Resources\Api\Budgets\IndexResource;
use App\Models\Budget;

class IndexController extends BudgetController
{
    public function __invoke(IndexRequest $request): IndexResource
    {
        /** @var \App\Models\User|null $user */
        $user = request()->user('api');

        $query = Budget::query()
            ->with(['project', 'type'])
            ->withCount('items')
            ->where('company_id', $user->company_id);

        $query = BudgetFilter::apply($query, $request->all());

        $count = $query->count();
        $budgets = $this->applyPagination($query)->orderByDesc('id')->get();

        return IndexResource::make($budgets)
            ->count($count)
            ->addMetadata('actions', $this->getUserPermissions());
    }
}
