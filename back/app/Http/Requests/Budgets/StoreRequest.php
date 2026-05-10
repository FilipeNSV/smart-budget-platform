<?php

namespace App\Http\Requests\Budgets;

class StoreRequest extends BudgetRequest
{
    public function authorize(): bool
    {
        return $this->authorizeAction('create');
    }

    public function rules(): array
    {
        return [
            'project' => ['required', 'exists:projects,uuid'],
            'budget_type' => ['nullable', 'exists:budget_types,uuid'],
            'status' => ['nullable', 'in:draft,finalized,canceled'],
            'simple_adjustment' => ['nullable', 'numeric'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.unit' => ['nullable', 'string', 'max:50'],
            'items.*.quantity' => ['required', 'numeric', 'min:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ];
    }
}
