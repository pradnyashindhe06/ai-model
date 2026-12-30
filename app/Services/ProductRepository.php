<?php

namespace App\Services;

use Illuminate\Support\Collection;
use RuntimeException;

class ProductRepository
{
    /** @return Collection<int, array<string,mixed>> */
    public function all(): Collection
    {
        $path = storage_path('app/products.json');

        if (! is_file($path)) {
            throw new RuntimeException('Product catalogue is unavailable.');
        }

        $products = json_decode((string) file_get_contents($path), true);

        if (! is_array($products)) {
            throw new RuntimeException('Product catalogue is invalid.');
        }

        return collect($products);
    }

    /** @return array<string,mixed>|null */
    public function find(int|string $id): ?array
    {
        return $this->all()->first(fn (array $product): bool => (string) $product['id'] === (string) $id);
    }

    /** @return Collection<int, array<string,mixed>> */
    public function relevant(string $query, int $limit = 6): Collection
    {
        $terms = collect(preg_split('/[\s,]+/', strtolower($query), -1, PREG_SPLIT_NO_EMPTY))
            ->filter(fn (string $term): bool => strlen($term) >= 3)
            ->take(8);

        if ($terms->isEmpty()) {
            return $this->all()->take($limit);
        }

        return $this->all()
            ->sortByDesc(function (array $product) use ($terms): int {
                $haystack = strtolower(implode(' ', [
                    $product['name'],
                    $product['category'],
                    $product['description'],
                    implode(' ', $product['tags'] ?? []),
                ]));

                return $terms->filter(fn (string $term): bool => str_contains($haystack, $term))->count();
            })
            ->filter(function (array $product) use ($terms): bool {
                $haystack = strtolower(implode(' ', [
                    $product['name'],
                    $product['category'],
                    $product['description'],
                    implode(' ', $product['tags'] ?? []),
                ]));

                return $terms->contains(fn (string $term): bool => str_contains($haystack, $term));
            })
            ->take($limit)
            ->values();
    }
}
