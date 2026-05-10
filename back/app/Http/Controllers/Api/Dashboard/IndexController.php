<?php

namespace App\Http\Controllers\Api\Dashboard;

use App\Http\Requests\Dashboard\IndexRequest;
use App\Http\Resources\Api\Dashboard\IndexResource;
use App\Services\Dashboard\DashboardService;

class IndexController extends DashboardController
{
    public function __invoke(IndexRequest $request, DashboardService $service): IndexResource
    {
        $data = $service->handle($request->validated());

        return IndexResource::make($data);
    }
}
