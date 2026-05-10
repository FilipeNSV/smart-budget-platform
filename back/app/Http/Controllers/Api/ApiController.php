<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;

class ApiController extends Controller
{
    /**
     * Apply pagination using `limit` and `page` from the request.
     * Exemple: GET /api/users?page=2&limit=5
     */
    protected function applyPagination(Builder $query, int $defaultLimit = 10): Builder
    {
        $limit = (int) request()->input('limit', $defaultLimit);
        $page = (int) request()->input('page', 1);
        $offset = ($page - 1) * $limit;

        return $query->limit($limit)->offset($offset);
    }
}
