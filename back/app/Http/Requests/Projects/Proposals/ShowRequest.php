<?php

namespace App\Http\Requests\Projects\Proposals;

class ShowRequest extends ProposalRequest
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
