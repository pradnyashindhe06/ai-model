<?php

namespace Tests\Feature;

use Tests\TestCase;

class StoreApiTest extends TestCase
{
    public function test_it_lists_and_filters_products(): void
    {
        $this->getJson('/api/products?category=Audio')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.available', true);
    }

    public function test_cart_uses_backend_prices_and_validates_ids(): void
    {
        $this->postJson('/api/cart/calculate', [
            'items' => [['product_id' => 101, 'quantity' => 2]],
        ])
            ->assertOk()
            ->assertJsonPath('data.subtotal', 4998)
            ->assertJsonPath('data.total', 5097);

        $this->postJson('/api/cart/calculate', [
            'items' => [['product_id' => 999, 'quantity' => 1]],
        ])->assertUnprocessable();
    }

    public function test_unavailable_products_cannot_be_added_to_cart(): void
    {
        $this->postJson('/api/cart/calculate', [
            'items' => [['product_id' => 106, 'quantity' => 1]],
        ])->assertUnprocessable();
    }

    public function test_checkout_returns_a_dummy_confirmation(): void
    {
        $this->postJson('/api/checkout', [
            'customer' => [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'phone' => '9876543210',
                'address' => 'Test address',
            ],
            'items' => [['product_id' => 103, 'quantity' => 1]],
        ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'confirmed')
            ->assertJsonPath('data.summary.total', 1398);
    }
}
