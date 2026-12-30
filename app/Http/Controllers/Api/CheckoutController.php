<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct(private readonly CartService $cart)
    {
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer.name' => ['required', 'string', 'max:100'],
            'customer.email' => ['required', 'email', 'max:150'],
            'customer.phone' => ['required', 'regex:/^[0-9+\s()-]{7,20}$/'],
            'customer.address' => ['required', 'string', 'max:300'],
            'items' => ['required', 'array', 'max:50'],
            'items.*.product_id' => ['required'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $summary = $this->cart->validateAndCalculate($validated['items']);

        return response()->json([
            'data' => [
                'order_reference' => 'DUMMY-'.Str::upper(Str::random(8)),
                'status' => 'confirmed',
                'customer' => [
                    'name' => $validated['customer']['name'],
                    'email' => $validated['customer']['email'],
                ],
                'summary' => $summary,
                'message' => 'Your dummy order was confirmed. No payment was taken.',
            ],
        ], 201);
    }
}
