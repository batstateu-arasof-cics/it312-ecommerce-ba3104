<?php

namespace App\Modules\Reviews\Http\Controllers;

use App\Contracts\OrderServiceInterface;
use App\Http\Controllers\Controller;
use App\Modules\Catalog\Models\Product;
use App\Modules\Reviews\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product, OrderServiceInterface $orders): RedirectResponse
    {
        $userId = $request->user()->id;

        if (! $orders->hasPurchased($userId, $product->id)) {
            abort(403, 'Only buyers can review this product.');
        }

        $alreadyReviewed = Review::where('product_id', $product->id)
            ->where('user_id', $userId)
            ->exists();

        if ($alreadyReviewed) {
            return back()->withErrors([
                'review' => 'You have already reviewed this product.',
            ]);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        Review::create([
            'product_id' => $product->id,
            'user_id' => $userId,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'is_approved' => true,
        ]);

        return back()->with('success', 'Review submitted.');
    }
}