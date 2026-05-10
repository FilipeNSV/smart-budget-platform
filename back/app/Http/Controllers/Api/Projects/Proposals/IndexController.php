<?php

namespace App\Http\Controllers\Api\Projects\Proposals;

use App\Filters\ProjectProposalFilter;
use App\Http\Requests\Projects\Proposals\IndexRequest;
use App\Http\Resources\Api\Projects\Proposals\IndexResource;
use App\Models\ProjectProposal;
use App\Models\User;

class IndexController extends ProposalController
{
    public function __invoke(IndexRequest $request): IndexResource
    {
        /** @var User|null $user */
        $user = request()->user('api');

        $query = ProjectProposal::query()
            ->with(['project'])
            ->whereHas('project', function ($query) use ($user) {
                $query->where('company_id', $user->company_id);
            });

        $query = ProjectProposalFilter::apply($query, $request->all());

        $count = $query->count();
        $proposals = $this->applyPagination($query)->orderByDesc('id')->get();

        return IndexResource::make($proposals)
            ->count($count)
            ->addMetadata('actions', $this->getUserPermissions());
    }
}
