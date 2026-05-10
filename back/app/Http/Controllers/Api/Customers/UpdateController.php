<?php

namespace App\Http\Controllers\Api\Customers;

use App\Enums\AuditModelType;
use App\Http\Requests\Customers\UpdateRequest;
use App\Http\Resources\Api\Customers\ShowResource;
use App\Models\Customer;
use App\Services\Audit\AuditLogger;

class UpdateController extends CustomerController
{
    protected array $logLabels = [
        'name' => 'Nome',
        'email' => 'E-mail',
        'phone' => 'Telefone',
        'cpf' => 'CPF',
        'cnpj' => 'CNPJ',
    ];

    public function __invoke(UpdateRequest $request, Customer $customer, AuditLogger $audit): ShowResource
    {
        $data = $request->validated();

        $before = $customer->only(array_keys($this->logLabels));

        // 1) atualiza campos do customer
        $customer->update(collect($data)->except(['contacts', 'addresses'])->toArray());

        $after = $customer->fresh()->only(array_keys($this->logLabels));

        $description = $audit->buildChangesDescription($before, $after, $this->logLabels);

        $audit->log(
            auth('api')->user(),
            AuditModelType::CUSTOMER,
            $customer->uuid,
            'updated',
            'Atualização de cliente',
            $description !== '' ? $description : 'Cliente atualizado com sucesso.'
        );

        // 2) sincroniza contatos
        if (array_key_exists('contacts', $data)) {
            $incoming = collect($data['contacts'] ?? []);

            // remove os que não vieram mais
            $keepUuids = $incoming->pluck('uuid')->filter()->values();
            $customer->contacts()->whereNotIn('uuid', $keepUuids)->delete();

            // upsert por uuid
            foreach ($incoming as $row) {
                $payload = [
                    'field' => $row['field'] ?? null,
                    'value' => $row['value'] ?? null,
                ];

                if (! empty($row['uuid'])) {
                    $customer->contacts()->updateOrCreate(['uuid' => $row['uuid']], $payload);
                } else {
                    $customer->contacts()->create($payload);
                }
            }
        }

        // 3) sincroniza endereços
        if (array_key_exists('addresses', $data)) {
            $incoming = collect($data['addresses'] ?? []);

            $keepUuids = $incoming->pluck('uuid')->filter()->values();
            $customer->addresses()->whereNotIn('uuid', $keepUuids)->delete();

            foreach ($incoming as $row) {
                $payload = collect($row)->except(['uuid'])->toArray();

                if (! empty($row['uuid'])) {
                    $customer->addresses()->updateOrCreate(['uuid' => $row['uuid']], $payload);
                } else {
                    $customer->addresses()->create($payload);
                }
            }
        }

        return ShowResource::make($customer);
    }
}
