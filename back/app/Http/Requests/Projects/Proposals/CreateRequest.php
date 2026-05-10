<?php

namespace App\Http\Requests\Projects\Proposals;

class CreateRequest extends ProposalRequest
{
    public function authorize(): bool
    {
        return $this->authorizeAction('create');
    }

    public function rules(): array
    {
        return [
            'project' => ['required', 'exists:projects,uuid'],
        ];
    }
}
