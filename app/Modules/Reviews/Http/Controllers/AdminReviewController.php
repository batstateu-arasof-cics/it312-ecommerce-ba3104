<?php

namespace App\Modules\Reviews\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Reviews\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::with(['user', 'product'])
            ->latest()
            ->get();

        return view('reviews::admin.index', [
            'reviews' => $reviews,
        ]);
    }

    public function toggle(Review $review): RedirectResponse
    {
        $review->is_approved = ! $review->is_approved;
        $review->save();

        $status = $review->is_approved ? 'shown (approved).' : 'hidden.';

        return back()->with('success', 'Review ' . $status);
    }
}