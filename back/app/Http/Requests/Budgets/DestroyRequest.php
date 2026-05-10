<?php

namespace App\Http\Requests\Budgets;

class DestroyRequest extends BudgetRequest
{
    public function authorize(): bool
    {
        return $this->authorizeAction('delete');
    }

    public function rules(): array
    {
        return [];
    }
}
