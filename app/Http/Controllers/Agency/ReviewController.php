<?php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use App\Http\Requests\Agency\StoreReviewReplyRequest;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $agency = $request->user()->agency()->firstOrFail();

        $reviews = $agency->approvedReviews()
            ->with('client:user_id,full_name,role,avatar_path')
            ->latest('moderated_at')
            ->paginate(10);

        return view('agency.reviews', [
            'agency' => $agency,
            'reviews' => $reviews,
        ]);
    }

    public function reply(StoreReviewReplyRequest $request, Review $review): RedirectResponse
    {
        // Business Rule 2: Only one public official reply per approved review; delete/hide disabled
        Gate::authorize('reply', $review);

        $review->update([
            'agency_reply' => $request->validated('agency_reply'),
            'replied_at' => now(),
        ]);

        return redirect()->route('agency.reviews.index')
            ->with('success', 'Official reply published publicly. Reviews remain immutable.');
    }
}
