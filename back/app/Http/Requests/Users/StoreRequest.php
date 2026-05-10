<?php

namespace App\Http\Requests\Users;

use App\Enums\ResourceUserPermissions;
use App\Enums\UserRole;
use Illuminate\Validation\Rule;

class StoreRequest extends UserRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->authorizeAction('create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // --> USER FIELDS <--
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:3'],
            'role' => ['required', 'string', Rule::enum(UserRole::class)],
            'cpf' => ['nullable', 'string', 'size:11', 'regex:/^\d{11}$/', Rule::unique('users', 'cpf')], // cpf: exactly 11 digits (BR)
            'phone' => ['nullable', 'string', 'min:10', 'max:11', 'regex:/^\d{10,11}$/'], // phone: allow 10-11 digits (BR)
            'is_active' => ['sometimes', 'boolean'],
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

            // --> PERMISSIONS FIELDS <--
            'permissions' => [
                'nullable',
                'array',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! is_array($value)) {
                        return;
                    }

                    $resources = collect($value)
                        ->pluck('resource')
                        ->filter(fn ($r) => ! is_null($r) && $r !== '')
                        ->values();

                    $duplicates = $resources->duplicates()->values();

                    if ($duplicates->isNotEmpty()) {
                        $fail('Não é permitido repetir permissões para o mesmo recurso: '.$duplicates->implode(', ').'.');
                    }
                },
            ],
            'permissions.*.uuid' => ['nullable', 'uuid'],
            'permissions.*.resource' => ['required', Rule::enum(ResourceUserPermissions::class)],
            'permissions.*.can_create' => ['sometimes', 'boolean'],
            'permissions.*.can_index' => ['sometimes', 'boolean'],
            'permissions.*.can_show' => ['sometimes', 'boolean'],
            'permissions.*.can_edit' => ['sometimes', 'boolean'],
            'permissions.*.can_delete' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $cpf = $this->input('cpf');
        $phone = $this->input('phone');

        $addresses = $this->input('addresses');
        $zipCode = is_array($addresses) ? ($addresses['zip_code'] ?? null) : null;

        $this->merge([
            'cpf' => is_string($cpf) ? preg_replace('/\D+/', '', $cpf) : $cpf,
            'phone' => is_string($phone) ? preg_replace('/\D+/', '', $phone) : $phone,
            'addresses' => is_array($addresses)
                ? array_merge($addresses, [
                    'zip_code' => is_string($zipCode) ? preg_replace('/\D+/', '', $zipCode) : $zipCode,
                ])
                : $addresses,
        ]);
    }
}
