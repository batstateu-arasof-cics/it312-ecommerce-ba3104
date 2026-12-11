{{-- Included by Catalog team's product page: @includeIf('reviews::partials.product-reviews', ['product' => $product]) --}}
@php
    $currentUser = auth()->user();
    $reviewSection = app(\App\Modules\Reviews\Services\ReviewService::class)
        ->getProductSectionData($product->id, $currentUser?->id);

    $reviews = $reviewSection['reviews'];
    $average = $reviewSection['average'];
    $hasPurchased = $reviewSection['hasPurchased'];
    $hasReviewed = $reviewSection['hasReviewed'];
    $canReview = $reviewSection['canReview'];
@endphp

<section class="bg-white rounded shadow p-6 mt-8">
    <h2 class="text-lg font-semibold mb-1">Reviews</h2>
    <p class="text-sm text-gray-600 mb-4">
        {{ $average ? $average.' / 5 from '.$reviews->count().' review(s)' : 'No reviews yet.' }}
    </p>

    @if (session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800 text-sm">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($canReview)
        <form action="{{ route('reviews.store', $product) }}" method="POST" class="mb-6 space-y-3 border-t pt-4">
            @csrf

            <div>
                <label for="rating" class="block text-sm font-medium mb-1">Rating (1–5)</label>
                <select name="rating" id="rating" required class="border rounded px-3 py-2 text-sm">
                    <option value="">Select rating</option>
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" {{ (string) old('rating') === (string) $i ? 'selected' : '' }}>
                            {{ $i }} {{ $i === 1 ? 'Star' : 'Stars' }}
                        </option>
                    @endfor
                </select>
            </div>

            <div>
                <label for="comment" class="block text-sm font-medium mb-1">Comment (optional)</label>
                <textarea name="comment" id="comment" rows="3" maxlength="2000" class="w-full border rounded px-3 py-2 text-sm">{{ old('comment') }}</textarea>
            </div>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded text-sm">
                Submit Review
            </button>
        </form>
    @elseif ($currentUser && $hasReviewed)
        <p class="mb-6 border-t pt-4 text-sm text-gray-600">
            You have already reviewed this product.
        </p>
    @elseif ($currentUser && ! $hasPurchased)
        <p class="mb-6 border-t pt-4 text-sm text-gray-600">
            Only verified buyers can review this product.
        </p>
    @endif

    @foreach ($reviews as $review)
        <div class="border-t py-3">
            <p class="text-sm"><strong>{{ $review->user->name }}</strong> · {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</p>
            <p class="text-sm text-gray-700">{{ $review->comment }}</p>
        </div>
    @endforeach
</section>

<section class="bg-white rounded shadow p-6 mt-8">
    <h2 class="text-lg font-semibold mb-1">Reviews</h2>
    <p class="text-sm text-gray-600 mb-4">
        {{ $average ? $average.' / 5 from '.$reviews->count().' review(s)' : 'No reviews yet.' }}
    </p>

    @if (session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800 text-sm">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($canReview)
        <form action="{{ route('reviews.store', $product) }}" method="POST" class="mb-6 space-y-3 border-t pt-4">
            @csrf

            <div>
                <label for="rating" class="block text-sm font-medium mb-1">Rating (1–5)</label>
                <select name="rating" id="rating" required class="border rounded px-3 py-2 text-sm">
                    <option value="">Select rating</option>
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" {{ (string) old('rating') === (string) $i ? 'selected' : '' }}>
                            {{ $i }} {{ $i === 1 ? 'Star' : 'Stars' }}
                        </option>
                    @endfor
                </select>
            </div>

            <div>
                <label for="comment" class="block text-sm font-medium mb-1">Comment (optional)</label>
                <textarea name="comment" id="comment" rows="3" maxlength="2000" class="w-full border rounded px-3 py-2 text-sm">{{ old('comment') }}</textarea>
            </div>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded text-sm">
                Submit Review
            </button>
        </form>
    @elseif ($currentUser && $hasReviewed)
        <p class="mb-6 border-t pt-4 text-sm text-gray-600">
            You have already reviewed this product.
        </p>
    @elseif ($currentUser && ! $hasPurchased)
        <p class="mb-6 border-t pt-4 text-sm text-gray-600">
            Only verified buyers can review this product.
        </p>
    @endif

    @foreach ($reviews as $review)
        <div class="border-t py-3">
            <p class="text-sm"><strong>{{ $review->user->name }}</strong> · {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</p>
            <p class="text-sm text-gray-700">{{ $review->comment }}</p>
        </div>
    @endforeach
</section>