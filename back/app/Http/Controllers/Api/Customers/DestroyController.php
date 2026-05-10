<?php

namespace App\Http\Controllers\Api\Customers;

use App\Enums\AuditModelType;
use App\Http\Requests\Customers\DestroyRequest;
use App\Models\Customer;
use App\Services\Audit\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DestroyController extends CustomerController
{
    public function __invoke(DestroyRequest $request, Customer $customer): JsonResponse
    {
        DB::transaction(function () use ($customer) {
            if (method_exists($customer, 'contacts')) {
                $customer->contacts()->delete();
            }

            if (method_exists($customer, 'addresses')) {
                $customer->addresses()->delete();
            }

            $customer->delete();

            app(AuditLogger::class)->log(
                auth('api')->user(),
                AuditModelType::CUSTOMER,
                $customer->uuid,
                'deleted',
                'Remoção de cliente',
                'Cliente removido com sucesso.'
            );
        });

        return response()->json([
            'status' => [
                'code' => 200,
                'text' => 'Cliente removido com sucesso.',
            ],
        ]);
    }
}
