<?php

namespace App\Http\Requests\Projects\Proposals;

class IndexRequest extends ProposalRequest
{
    public function authorize(): bool
    {
        return $this->authorizeAction('index');
    }

    public function rules(): array
    {
        return [
            'proposal_number' => ['nullable', 'string'],
            'title' => ['nullable', 'string'],
            'project' => ['nullable', 'exists:projects,uuid'],
            'customer' => ['nullable', 'exists:customers,uuid'],
            'created_at' => ['nullable', 'date'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
