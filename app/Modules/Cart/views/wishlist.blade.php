@extends('layouts.app')

@section('title', 'Wishlist')

@section('content')
<h1 class="text-2xl font-bold mb-6">Your wishlist</h1>

@if ($items->isEmpty())
    <p>Your wishlist is empty. <a href="{{ route('catalog.index') }}" class="underline">Continue shopping</a></p>
@else
    <div class="bg-white rounded shadow divide-y">
        @foreach ($items as $item)
            <div class="p-4 flex items-center justify-between gap-4">
                <div>
                    <p class="font-medium">{{ $item->product->name }}</p>
                    <p class="text-sm text-gray-600">₱{{ number_format($item->product->price, 2) }}</p>
                </div>
                <form method="POST" action="{{ route('wishlist.toggle', $item->product) }}">
                    @csrf
                    <button type="submit" class="text-sm text-red-600 underline">Remove</button>
                </form>
            </div>
        @endforeach
    </div>
@endif
@endsection
