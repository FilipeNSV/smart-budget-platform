<?php

namespace App\Http\Requests\Customers;

use App\Services\Validators\CnpjValidator;
use App\Services\Validators\CpfValidator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateRequest extends CustomerRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->authorizeAction('edit');
    }

    /**
     * Validation for updating a customer.
     */
    public function rules(): array
    {
        $customerId = $this->route('customer')?->id ?? null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'nullable', 'email', 'max:255',
                Rule::unique('customers', 'email')->ignore($customerId),
            ],
            'phone' => ['required', 'nullable', 'string', 'max:50'],
            'cnpj' => ['required', 'nullable', 'string', 'max:20'],
            'cpf' => ['required', 'nullable', 'string', 'max:14'],
            'company_id' => ['required', 'nullable', 'integer', 'exists:companies,id'],

            // --> ADDRESSES FIELDS <--
            'addresses' => ['nullable', 'array'],
            'addresses.*.uuid' => ['nullable', 'uuid'], // importante p/ update
            'addresses.*.country' => ['nullable', 'string', 'max:100'],
            'addresses.*.zip_code' => ['nullable', 'string', 'max:20'],
            'addresses.*.state' => ['nullable', 'string', 'max:100'],
            'addresses.*.city' => ['nullable', 'string', 'max:100'],
            'addresses.*.district' => ['nullable', 'string', 'max:100'],
            'addresses.*.street' => ['nullable', 'string', 'max:150'],
            'addresses.*.number' => ['nullable', 'string', 'max:30'],
            'addresses.*.complement' => ['nullable', 'string', 'max:150'],

            // --> CONTACTS FIELDS <--
            'contacts' => ['nullable', 'array'],
            'contacts.*.uuid' => ['nullable', 'uuid'],
            'contacts.*.field' => ['required_with:contacts', 'string', 'max:50'],
            'contacts.*.value' => ['required_with:contacts', 'string', 'max:255'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('cpf')) {
            $cpf = $this->input('cpf');

            $this->merge([
                'cpf' => is_string($cpf) ? preg_replace('/\D+/', '', $cpf) : $cpf,
            ]);
        }

        if ($this->has('cnpj')) {
            $cnpj = $this->input('cnpj');

            $this->merge([
                'cnpj' => is_string($cnpj) ? preg_replace('/\D+/', '', $cnpj) : $cnpj,
            ]);
        }

        if ($this->has('phone')) {
            $phone = $this->input('phone');

            $this->merge([
                'phone' => is_string($phone) ? preg_replace('/\D+/', '', $phone) : $phone,
            ]);
        }

        if ($this->has('addresses') && is_array($this->input('addresses'))) {
            $addresses = $this->input('addresses');

            $addresses = array_map(function ($row) {
                if (! is_array($row)) {
                    return $row;
                }

                if (array_key_exists('zip_code', $row) && is_string($row['zip_code'])) {
                    $row['zip_code'] = preg_replace('/\D+/', '', $row['zip_code']);
                }

                return $row;
            }, $addresses);

            $this->merge(['addresses' => $addresses]);
        }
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
