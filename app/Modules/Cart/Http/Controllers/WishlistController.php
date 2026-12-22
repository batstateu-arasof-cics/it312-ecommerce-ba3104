<?php

namespace App\Modules\Cart\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Cart\Models\WishlistItem;
use App\Modules\Catalog\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $items = WishlistItem::with('product')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('cart::wishlist', compact('items'));
    }

    public function toggle(Request $request, Product $product)
    {
        $item = WishlistItem::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        if ($item) {
            $item->delete();

            return back()->with('success', $product->name.' removed from wishlist.');
        }

        WishlistItem::create([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
        ]);

        return back()->with('success', $product->name.' added to wishlist.');
    }
}
