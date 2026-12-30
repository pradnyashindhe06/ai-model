<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function __construct(private readonly ProductRepository $products)
    {
    }

    /** @param array<int,array{product_id:mixed,quantity:mixed}> $items */
    public function validateAndCalculate(array $items): array
    {
        $catalogue = $this->products->all()->keyBy(fn (array $product): string => (string) $product['id']);
        $validated = [];
        $subtotal = 0;

        foreach ($items as $item) {
            $id = (string) ($item['product_id'] ?? '');
            $quantity = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT);

            if (! $catalogue->has($id) || $quantity === false || $quantity < 1 || $quantity > 10) {
                throw ValidationException::withMessages([
                    'items' => 'The cart contains an invalid product or quantity.',
                ]);
            }

            $product = $catalogue[$id];

            if (! $product['available']) {
                throw ValidationException::withMessages([
                    'items' => 'One or more products are unavailable.',
                ]);
            }

            $subtotal += (int) $product['price'] * $quantity;
            $validated[] = [
                'product_id' => $id,
                'quantity' => $quantity,
                'product' => $product,
                'line_total' => (int) $product['price'] * $quantity,
            ];
        }

        return [
            'items' => $validated,
            'subtotal' => $subtotal,
            'shipping' => $subtotal >= 5000 ? 0 : 99,
            'total' => $subtotal + ($subtotal >= 5000 ? 0 : 99),
            'currency' => 'INR',
        ];
    }
}
