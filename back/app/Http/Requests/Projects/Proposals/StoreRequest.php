<?php

namespace App\Http\Requests\Projects\Proposals;

class StoreRequest extends ProposalRequest
{
    public function authorize(): bool
    {
        return $this->authorizeAction('create');
    }

    public function rules(): array
    {
        return [
            'project' => ['required', 'exists:projects,uuid'],
            'title' => ['required', 'string', 'max:255'],
            'client_name' => ['required', 'string', 'max:255'],
            'issue_date' => ['nullable', 'date'],
            'validity_days' => ['nullable', 'integer', 'min:0'],
            'simple_adjustment' => ['nullable', 'numeric'],
            'additional_information' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.unit' => ['nullable', 'string', 'max:50'],
            'items.*.quantity' => ['required', 'numeric', 'min:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ];
    }
}
