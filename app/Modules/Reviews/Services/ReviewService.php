<?php

namespace App\Modules\Reviews\Services;

use App\Contracts\OrderServiceInterface;
use App\Contracts\ReviewServiceInterface;
use App\Modules\Reviews\Models\Review;
use Illuminate\Database\Eloquent\Collection;

class ReviewService implements ReviewServiceInterface
{
    public function __construct(
        private readonly OrderServiceInterface $orders
    ) {}

    public function getAverageRating(int $productId): ?float
    {
        $average = Review::where('product_id', $productId)
            ->where('is_approved', true)
            ->avg('rating');

        return $average === null ? null : round((float) $average, 1);
    }

    /**
     * @return array{
     *     reviews: Collection<int, Review>,
     *     average: ?float,
     *     hasPurchased: bool,
     *     hasReviewed: bool,
     *     canReview: bool
     * }
     */
    public function getProductSectionData(int $productId, ?int $userId): array
    {
        $reviews = Review::with('user')
            ->where('product_id', $productId)
            ->where('is_approved', true)
            ->latest()
            ->get();

        $average = $this->getAverageRating($productId);

        $hasPurchased = false;
        $hasReviewed = false;

        if ($userId !== null) {
            $hasPurchased = $this->orders->hasPurchased($userId, $productId);
            $hasReviewed = $this->hasReviewed($userId, $productId);
        }

        return [
            'reviews' => $reviews,
            'average' => $average,
            'hasPurchased' => $hasPurchased,
            'hasReviewed' => $hasReviewed,
            'canReview' => $userId !== null && $hasPurchased && ! $hasReviewed,
        ];
    }

    public function hasReviewed(int $userId, int $productId): bool
    {
        return Review::where('product_id', $productId)
            ->where('user_id', $userId)
            ->exists();
    }

    /**
     * @param  array{rating: int|string, comment?: ?string}  $data
     */
    public function createReview(int $userId, int $productId, array $data): Review
    {
        return Review::create([
            'product_id' => $productId,
            'user_id' => $userId,
            'rating' => (int) $data['rating'],
            'comment' => $data['comment'] ?? null,
            'is_approved' => true,
        ]);
    }

    /**
     * @return Collection<int, Review>
     */
    public function getModerationReviews(): Collection
    {
        return Review::with(['user', 'product'])
            ->latest()
            ->get();
    }

    public function toggleApproval(Review $review): Review
    {
        $review->is_approved = ! $review->is_approved;
        $review->save();

        return $review;
    }
}