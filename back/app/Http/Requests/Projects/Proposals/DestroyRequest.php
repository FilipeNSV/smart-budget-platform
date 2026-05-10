<?php

namespace App\Http\Requests\Projects\Proposals;

class DestroyRequest extends ProposalRequest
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
