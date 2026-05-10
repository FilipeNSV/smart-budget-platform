<?php

namespace App\Http\Requests\Budgets;

class CreateRequest extends BudgetRequest
{
    public function authorize(): bool
    {
        return $this->authorizeAction('create');
    }

    public function rules(): array
    {
        return [
            'project' => ['nullable', 'exists:projects,uuid'],
        ];
    }
}
