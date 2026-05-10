<?php

namespace App\Http\Requests\Projects;

class StoreRequest extends ProjectRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->authorizeAction('create');
    }

    /**
     * Basic validation for creating a customer.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'customer' => ['required', 'exists:customers,uuid'],
            'company_id' => ['nullable', 'exists:companies,id'],
        ];
    }
}
