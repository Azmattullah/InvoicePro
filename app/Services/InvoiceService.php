<?php

namespace App\Services;

class InvoiceService
{
    public function generateInvoiceNumber()
    {
        return 'INV-' . now()->format('Ymd') . '-' . rand(1000,9999);
    }

    public function calculateTotals(array $items, float $taxRate = 0, float $discount = 0)
    {
        $subtotal = collect($items)->sum(fn($i) => $i['quantity'] * $i['unit_price']);
        $taxAmount = ($subtotal * $taxRate) / 100;
        $total = ($subtotal + $taxAmount) - $discount;

        return [
            'subtotal' => $subtotal,
            'tax' => $taxAmount,
            'total' => max(0, $total)
        ];
    }
}

