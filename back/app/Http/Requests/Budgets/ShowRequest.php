<?php

namespace App\Http\Requests\Budgets;

class ShowRequest extends BudgetRequest
{
    public function authorize(): bool
    {
        return $this->authorizeAction('show');
    }

    public function rules(): array
    {
        return [];
    }
}
