<?php

namespace App\Http\Requests\Users;

use App\Enums\ResourceUserPermissions;
use App\Enums\UserRole;
use Illuminate\Validation\Rule;

class UpdateRequest extends UserRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->authorizeAction('edit');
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
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['nullable', 'string', Rule::enum(UserRole::class)],
            'cpf' => ['nullable', 'string', 'size:11', 'regex:/^\d{11}$/', Rule::unique('users', 'cpf')->ignore($this->user)], // cpf: exactly 11 digits (BR)
            'phone' => ['nullable', 'string', 'min:10', 'max:11', 'regex:/^\d{10,11}$/'], // phone: allow 10-11 digits (BR)
            'is_active' => ['sometimes', 'boolean'],
            'company_id' => ['nullable', 'exists:companies,id'],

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

            // --> PERMISSIONS FIELDS <--
            'permissions' => ['nullable', 'array',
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
        if ($this->has('cpf')) {
            $cpf = $this->input('cpf');

            $this->merge([
                'cpf' => is_string($cpf) ? preg_replace('/\D+/', '', $cpf) : $cpf,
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
}
