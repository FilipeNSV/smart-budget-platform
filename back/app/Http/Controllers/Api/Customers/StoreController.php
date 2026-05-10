<?php

namespace App\Http\Controllers\Api\Customers;

use App\Enums\AuditModelType;
use App\Http\Requests\Customers\StoreRequest;
use App\Http\Resources\Api\Customers\ShowResource;
use App\Models\Customer;
use App\Services\Audit\AuditLogger;
use Illuminate\Support\Facades\DB;

class StoreController extends CustomerController
{
    public function __invoke(StoreRequest $request): ShowResource
    {
        $data = $request->validated();

        if (empty($data['company_id'])) {
            $data['company_id'] = auth('api')->user()->company_id;
        }

        $contacts = $data['contacts'] ?? [];
        $addresses = $data['addresses'] ?? [];

        unset($data['contacts'], $data['addresses']);

        $customer = DB::transaction(function () use ($data, $contacts, $addresses) {
            /** @var Customer $customer */
            $customer = Customer::create($data);

            if (! empty($contacts)) {
                $customer->contacts()->createMany($contacts);
            }

            if (! empty($addresses)) {
                $customer->addresses()->createMany($addresses);
            }

            app(AuditLogger::class)->log(
                auth('api')->user(),
                AuditModelType::CUSTOMER,
                $customer->uuid,
                'created',
                'Registro de cliente',
                'Cliente registrado com sucesso.'
            );

            return $customer->load(['company', 'contacts', 'addresses']);
        });

        return ShowResource::make($customer);
    }
}
