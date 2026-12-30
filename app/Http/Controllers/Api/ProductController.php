<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProductRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private readonly ProductRepository $products)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->string('search'));
        $category = trim((string) $request->string('category'));
        $maxPrice = $request->integer('max_price');

        $products = $this->products->all()
            ->filter(function (array $product) use ($search, $category, $maxPrice): bool {
                $matchesSearch = $search === '' || str_contains(
                    strtolower(implode(' ', [$product['name'], $product['description'], $product['category']])),
                    strtolower($search)
                );
                $matchesCategory = $category === '' || strtolower($product['category']) === strtolower($category);
                $matchesPrice = $maxPrice <= 0 || (int) $product['price'] <= $maxPrice;

                return $matchesSearch && $matchesCategory && $matchesPrice;
            })
            ->values();

        return response()->json([
            'data' => $products,
            'categories' => $this->products->all()->pluck('category')->unique()->sort()->values(),
        ]);
    }

    public function show(int|string $product): JsonResponse
    {
        $found = $this->products->find($product);

        if ($found === null) {
            return response()->json(['message' => 'Product not found.'], 404);
        }

        return response()->json(['data' => $found]);
    }
}
