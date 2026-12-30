<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\GeminiService;
use App\Services\ProductRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class AiController extends Controller
{
    public function __construct(
        private readonly GeminiService $gemini,
        private readonly ProductRepository $products,
    ) {
    }

    public function assistant(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:3', 'max:1800'],
            'history' => ['sometimes', 'array', 'max:4'],
            'history.*.role' => ['required_with:history', 'in:user,model'],
            'history.*.content' => ['required_with:history', 'string', 'max:1800'],
        ]);

        $contextProducts = $this->products->relevant($validated['message']);
        $context = $this->contextFor($contextProducts);

        return $this->respondWithAi(
            $validated['message'],
            $context,
            $validated['history'] ?? []
        );
    }

    public function explain(Request $request, int|string $product): JsonResponse
    {
        $found = $this->products->find($product);

        if ($found === null) {
            return response()->json(['message' => 'Product not found.'], 404);
        }

        $prompt = 'Explain this product in simple language for a shopper. Use only the supplied verified data.';

        return $this->respondWithAi($prompt, $this->contextFor(collect([$found])), []);
    }

    public function recommendations(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category' => ['sometimes', 'nullable', 'string', 'max:80'],
            'budget' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:1000000'],
            'preferences' => ['sometimes', 'nullable', 'string', 'max:500'],
        ]);

        $query = implode(' ', [
            $validated['category'] ?? '',
            $validated['preferences'] ?? '',
            isset($validated['budget']) ? 'under '.$validated['budget'].' rupees' : '',
        ]);

        $contextProducts = $this->products->relevant($query ?: 'recommend products', 8);

        $prompt = 'Recommend suitable products using only the supplied verified context.'
            .' Category: '.($validated['category'] ?? 'any').'.'
            .' Budget: '.(isset($validated['budget']) ? 'up to '.$validated['budget'].' INR' : 'not specified').'.'
            .' Preferences: '.($validated['preferences'] ?? 'none').'.';

        return $this->respondWithAi($prompt, $this->contextFor($contextProducts), []);
    }

    private function respondWithAi(string $prompt, string $context, array $history): JsonResponse
    {
        try {
            $result = $this->gemini->generate($prompt, $context, $history);
            $validIds = $this->products->all()->pluck('id')->map(fn ($id): int => (int) $id)->all();
            $productIds = collect($result['product_ids'])
                ->filter(fn (int $id): bool => in_array($id, $validIds, true))
                ->unique()
                ->take(config('gemini.max_recommendations'))
                ->values()
                ->all();

            $products = collect($productIds)
                ->map(fn (int $id) => $this->products->find($id))
                ->filter()
                ->values();

            return response()->json([
                'data' => [
                    'answer' => $result['answer'],
                    'products' => $products,
                ],
            ]);
        } catch (RuntimeException $exception) {
            Log::warning('Gemini request failed.', ['error' => $exception->getMessage()]);

            return response()->json([
                'message' => 'The AI assistant is temporarily unavailable.',
            ], 503);
        }
    }

    private function contextFor($products): string
    {
        return $products->map(fn (array $product): string => json_encode([
            'id' => $product['id'],
            'name' => $product['name'],
            'description' => $product['description'],
            'price' => $product['price'],
            'category' => $product['category'],
            'available' => $product['available'],
            'specifications' => $product['specifications'],
        ], JSON_UNESCAPED_SLASHES))->implode("\n");
    }
}
