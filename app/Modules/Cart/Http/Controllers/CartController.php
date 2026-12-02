<?php

namespace App\Modules\Cart\Http\Controllers;

use App\Contracts\CartServiceInterface;
use App\Contracts\CatalogServiceInterface;
use App\Http\Controllers\Controller;
use App\Modules\Cart\Models\CartItem;
use App\Modules\Catalog\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        private CartServiceInterface $cart,
        private CatalogServiceInterface $catalog,
    ) {}

    public function index(Request $request)
    {
        $items = $this->cart->getItems($request->user()->id);
        $subtotal = $this->cart->getSubtotal($request->user()->id);

        return view('cart::index', compact('items', 'subtotal'));
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1']]);

        $item = CartItem::firstOrNew([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
        ]);
        $newQuantity = ($item->quantity ?? 0) + $data['quantity'];

        if (! $this->catalog->isAvailable($product->id, $newQuantity)) {
            return back()->with('error', 'Adding more than the available stock is not allowed.');
        }

        $item->quantity = $newQuantity;
        $item->save();

        return redirect()->route('cart.index')->with('success', $product->name.' added to cart.');
    }

    public function update(Request $request, CartItem $item)
    {
        if ($item->user_id !== $request->user()->id) {
            abort(403);
        }

        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1']]);

        if (! $this->catalog->isAvailable($item->product_id, $data['quantity'])) {
            return back()->with('error', 'Updating quantity beyond available stock is not allowed.');
        }

        $item->quantity = $data['quantity'];
        $item->save();

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function remove(Request $request, CartItem $item)
    {
        if ($item->user_id !== $request->user()->id) {
            abort(403);
        }

        $item->delete();

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }
}
