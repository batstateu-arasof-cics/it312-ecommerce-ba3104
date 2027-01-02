@extends('layouts.app')

@section('title', 'Search')

@section('content')
<form method="GET" action="{{ route('search.index') }}" class="flex gap-2 mb-6">
    <input name="q" value="{{ $query }}" placeholder="Search products" class="flex-1 border rounded px-3 py-2">
    {{-- TODO (Search team): category, price range, rating and sort inputs --}}
    <button class="bg-gray-900 text-white rounded px-4">Search</button>


    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
            <label class="block">
                <span class="block text-gray-600 mb-1">Category</span>
                <select name="category_id" class="w-full border rounded px-3 py-2">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) ($input['category_id'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>

            <label class="block">
                <span class="block text-gray-600 mb-1">Min price (₱)</span>
                <input type="number" name="min_price" value="{{ $input['min_price'] ?? '' }}" min="0" step="0.01" class="w-full border rounded px-3 py-2">
            </label>

            <label class="block">
                <span class="block text-gray-600 mb-1">Max price (₱)</span>
                <input type="number" name="max_price" value="{{ $input['max_price'] ?? '' }}" min="0" step="0.01" class="w-full border rounded px-3 py-2">
            </label>

            <label class="block">
                <span class="block text-gray-600 mb-1">Sort by</span>
                <select name="sort" class="w-full border rounded px-3 py-2">
                    @foreach ($sorts as $value => $label)
                        <option value="{{ $value }}" @selected(($input['sort'] ?? 'newest') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
    </div>
</form>

<p class="text-sm text-gray-500 mb-4">{{ $products->total() }} result(s){{ $query !== '' ? ' for "'.$query.'"' : '' }}</p>

@if ($products->isEmpty())
    <p class="text-gray-500">No products match your search and filters.</p>
@else
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @foreach ($products as $product)
            <a href="{{ route('catalog.show', $product) }}" class="bg-white rounded shadow hover:shadow-md block p-3">
                <p class="text-xs text-gray-500">{{ $product->category->name }}</p>
                <p class="font-medium">{{ $product->name }}</p>
                <p class="font-bold">₱{{ number_format($product->price, 2) }}</p>
            </a>
        @endforeach
    </div>
@endif
<div class="mt-6">{{ $products->links() }}</div>
@endsection
