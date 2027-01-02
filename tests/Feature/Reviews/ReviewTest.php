<?php

namespace Tests\Feature\Reviews;

use App\Contracts\OrderServiceInterface;
use App\Models\User;
use App\Modules\Catalog\Models\Product;
use App\Modules\Reviews\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_non_buyer_cannot_submit_a_review_and_receives_403(): void
    {
        $nonBuyer = User::factory()->create();
        $product = Product::first();

        $this->mock(OrderServiceInterface::class, function (MockInterface $mock): void {
            $mock->shouldReceive('hasPurchased')->andReturn(false);
        });

        $this->actingAs($nonBuyer)
            ->post(route('reviews.store', $product), [
                'rating' => 5,
                'comment' => 'Trying to review without buying.',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('reviews', [
            'user_id' => $nonBuyer->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_verified_buyer_can_submit_once_and_duplicate_is_rejected(): void
    {
        $buyer = User::factory()->create();
        $product = Product::first();

        $this->mock(OrderServiceInterface::class, function (MockInterface $mock): void {
            $mock->shouldReceive('hasPurchased')->andReturn(true);
        });

        $this->actingAs($buyer)
            ->post(route('reviews.store', $product), [
                'rating' => 5,
                'comment' => 'Great quality!',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('reviews', [
            'user_id' => $buyer->id,
            'product_id' => $product->id,
            'rating' => 5,
            'comment' => 'Great quality!',
        ]);

        $this->assertSame(
            1,
            Review::where('user_id', $buyer->id)->where('product_id', $product->id)->count()
        );

        // Second review by the same user for the same product must be rejected.
        $this->actingAs($buyer)
            ->post(route('reviews.store', $product), [
                'rating' => 4,
                'comment' => 'Second review attempt.',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('review');

        $this->assertSame(
            1,
            Review::where('user_id', $buyer->id)->where('product_id', $product->id)->count()
        );
    }

    public function test_admin_can_toggle_review_visibility(): void
    {
        $admin = User::where('email', 'admin@shop.test')->first();
        $review = Review::first();
        $this->assertNotNull($review);

        $initialApproval = (bool) $review->is_approved;

        $this->actingAs($admin)
            ->patch(route('admin.reviews.toggle', $review))
            ->assertRedirect();

        $this->assertSame(! $initialApproval, (bool) $review->fresh()->is_approved);
    }
}