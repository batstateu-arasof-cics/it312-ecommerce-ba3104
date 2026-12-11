@extends('layouts.app')

@section('title', 'Moderate Reviews')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold">Review Moderation</h1>
            <p class="text-sm text-gray-600">Hide or show customer reviews on product pages.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-600 hover:underline">
            &larr; Back to Admin Dashboard
        </a>
    </div>

    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b bg-gray-50">
                    <th class="py-3 px-4">Product</th>
                    <th class="py-3 px-4">Customer</th>
                    <th class="py-3 px-4">Rating</th>
                    <th class="py-3 px-4">Comment</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reviews as $review)
                    <tr class="border-b last:border-b-0">
                        <td class="py-3 px-4 font-medium">
                            {{ $review->product?->name ?? 'Product #' . $review->product_id }}
                        </td>
                        <td class="py-3 px-4">
                            {{ $review->user?->name ?? 'User #' . $review->user_id }}
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                            <span class="text-gray-500">({{ $review->rating }}/5)</span>
                        </td>
                        <td class="py-3 px-4 max-w-md">
                            {{ $review->comment ?: '—' }}
                        </td>
                        <td class="py-3 px-4 whitespace-nowrap">
                            @if ($review->is_approved)
                                <span class="px-2 py-1 rounded text-xs bg-green-100 text-green-800">Visible</span>
                            @else
                                <span class="px-2 py-1 rounded text-xs bg-yellow-100 text-yellow-800">Hidden</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right whitespace-nowrap">
                            <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 rounded text-xs font-medium {{ $review->is_approved ? 'bg-red-600 text-white' : 'bg-blue-600 text-white' }}">
                                    {{ $review->is_approved ? 'Hide' : 'Show' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-6 px-4 text-center text-gray-500">No reviews found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection