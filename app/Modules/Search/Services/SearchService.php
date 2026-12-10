<?php

namespace App\Modules\Search\Services;

use App\Contracts\SearchServiceInterface;
use App\Modules\Catalog\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SearchService implements SearchServiceInterface
{
    public function search(string $query, array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        $products = Product::active()->with('category');

        if ($query !== '') {
            $products->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%");
            });
        }

        // TODO (Search team): category_id filter
        if (! empty($filters['category_id'])) {
            $products->where('category_id', $filters['category_id']);
        }
        // TODO (Search team): min_price / max_price filter
        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $products->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $products->where('price', '<=', $filters['max_price']);
        }
        // TODO (Search team): min_rating filter (use ReviewServiceInterface or join reviews once Reviews team merges)
        // TODO (Search team): sort = price_asc | price_desc | newest
        match ($filters['sort'] ?? 'newest') {
            'price_asc' => $products->orderBy('price')->orderBy('id'),
            'price_desc' => $products->orderByDesc('price')->orderBy('id'),
            default => $products->latest()->orderByDesc('id'),
        };

        return $products->latest()->paginate($perPage)->withQueryString();
    }
}
