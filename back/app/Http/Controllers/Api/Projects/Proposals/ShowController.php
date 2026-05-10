<?php

namespace App\Http\Controllers\Api\Projects\Proposals;

use App\Http\Requests\Projects\Proposals\ShowRequest;
use App\Http\Resources\Api\Projects\Proposals\ShowResource;
use App\Models\ProjectProposal;

class ShowController extends ProposalController
{
    public function __invoke(ShowRequest $request, ProjectProposal $proposal): ShowResource
    {
        return ShowResource::make($proposal->load(['project', 'items']))
            ->addMetadata('actions', $this->getUserPermissions());
    }
}
