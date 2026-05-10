<?php

namespace App\Http\Requests\Budgets;

class IndexRequest extends BudgetRequest
{
    public function authorize(): bool
    {
        return $this->authorizeAction('index');
    }

    public function rules(): array
    {
        return [
            'project' => ['sometimes', 'exists:projects,uuid'],
            'status' => ['sometimes', 'string', 'max:50'],
            'created_at' => ['sometimes', 'date'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }
}
