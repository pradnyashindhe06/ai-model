<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart)
    {
    }

    public function calculate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => ['array', 'max:50'],
            'items.*.product_id' => ['required'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        return response()->json(['data' => $this->cart->validateAndCalculate($validated['items'])]);
    }
}
