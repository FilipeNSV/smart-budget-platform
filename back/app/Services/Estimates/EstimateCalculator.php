<?php

namespace App\Services\Estimates;

class EstimateCalculator
{
    public function normalizeItems(array $items): array
    {
        $normalized = [];

        foreach ($items as $index => $item) {
            $quantity = round((float) ($item['quantity'] ?? 0), 4);
            $unitPrice = round((float) ($item['unit_price'] ?? 0), 4);
            $subtotal = round($quantity * $unitPrice, 2);

            $normalized[] = [
                'description' => trim((string) ($item['description'] ?? '')),
                'unit' => $item['unit'] ?? null,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
                'sort_order' => $index + 1,
            ];
        }

        return $normalized;
    }

    public function summarize(array $items, float $simpleAdjustment = 0): array
    {
        $subtotal = round(collect($items)->sum('subtotal'), 2);
        $adjustment = round($simpleAdjustment, 2);
        $total = round($subtotal + $adjustment, 2);
        $quantityTotal = round((float) collect($items)->sum('quantity'), 4);

        return [
            'subtotal' => $subtotal,
            'simple_adjustment' => $adjustment,
            'total' => $total,
            'quantity_total' => $quantityTotal,
            'average_unit_price' => $quantityTotal > 0
                ? round($total / $quantityTotal, 2)
                : round($total, 2),
        ];
    }
}
