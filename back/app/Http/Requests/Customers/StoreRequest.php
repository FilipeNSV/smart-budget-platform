<?php

namespace App\Http\Requests\Customers;

use App\Services\Validators\CnpjValidator;
use App\Services\Validators\CpfValidator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreRequest extends CustomerRequest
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
            'email' => ['required', 'email', 'max:255', Rule::unique('customers', 'email')],
            'phone' => ['required', 'string', 'max:50'],
            'cnpj' => ['nullable', 'string', 'max:20'],
            'cpf' => ['nullable', 'string', 'max:14'],
            'company_id' => ['nullable', 'exists:companies,id'],

            // --> CONTACTS FIELDS <--
            'contacts' => ['nullable', 'array'],
            'contacts.*.field' => ['required_with:contacts', 'string', 'max:50'],
            'contacts.*.value' => ['required_with:contacts', 'string', 'max:255'],

            // --> ADDRESSES FIELDS <--
            'addresses' => ['nullable', 'array'],
            'addresses.*.country' => ['nullable', 'string', 'max:100'],
            'addresses.*.zip_code' => ['nullable', 'string', 'max:20'],
            'addresses.*.state' => ['nullable', 'string', 'max:100'],
            'addresses.*.city' => ['nullable', 'string', 'max:100'],
            'addresses.*.district' => ['nullable', 'string', 'max:100'],
            'addresses.*.street' => ['nullable', 'string', 'max:150'],
            'addresses.*.number' => ['nullable', 'string', 'max:30'],
            'addresses.*.complement' => ['nullable', 'string', 'max:150'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $cnpj = $this->input('cnpj');
        $cpf = $this->input('cpf');
        $phone = $this->input('phone');

        $addresses = $this->input('addresses');
        $zipCode = is_array($addresses) ? ($addresses['zip_code'] ?? null) : null;

        $this->merge([
            'cnpj' => is_string($cnpj) ? preg_replace('/\D+/', '', $cnpj) : $cnpj,
            'cpf' => is_string($cpf) ? preg_replace('/\D+/', '', $cpf) : $cpf,
            'phone' => is_string($phone) ? preg_replace('/\D+/', '', $phone) : $phone,
            'addresses' => is_array($addresses)
                ? array_merge($addresses, [
                    'zip_code' => is_string($zipCode) ? preg_replace('/\D+/', '', $zipCode) : $zipCode,
                ])
                : $addresses,
        ]);
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->filled('cpf') && ! CpfValidator::isValid($this->cpf)) {
                    $validator->errors()->add('cpf', 'O CPF informado é inválido.');
                }

                if ($this->filled('cnpj') && ! CnpjValidator::isValid($this->cnpj)) {
                    $validator->errors()->add('cnpj', 'O CNPJ informado é inválido.');
                }
            },
        ];
    }
}
