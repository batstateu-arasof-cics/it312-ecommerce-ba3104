@auth
    @php($inWishlist = \App\Modules\Cart\Models\WishlistItem::has(auth()->id(), $product->id))
    <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="mt-4">
        @csrf
        <button type="submit" class="border border-gray-900 text-gray-900 rounded px-4 py-2">
            {{ $inWishlist ? 'Remove from wishlist' : 'Add to wishlist' }}
        </button>
    </form>
@endauth
