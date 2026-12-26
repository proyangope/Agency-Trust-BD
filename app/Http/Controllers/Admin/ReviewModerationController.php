<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReviewStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ModerateReviewRequest;
use App\Models\Review;
use App\Services\TrustScoreService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReviewModerationController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->string('status', ReviewStatus::PENDING->value)->toString();
        $validStatuses = array_map(static fn (ReviewStatus $s): string => $s->value, ReviewStatus::cases());

        if (! in_array($statusFilter, [...$validStatuses, 'ALL'], true)) {
            $statusFilter = ReviewStatus::PENDING->value;
        }

        $reviews = Review::query()
            ->with(['client:user_id,full_name,email,role', 'agency:agency_id,agency_name,city'])
            ->when($statusFilter !== 'ALL', fn ($q) => $q->where('status', $statusFilter))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.reviews', [
            'reviews' => $reviews,
            'statusFilter' => $statusFilter,
            'statuses' => ReviewStatus::cases(),
        ]);
    }

    public function approve(
        ModerateReviewRequest $request,
        Review $review,
        TrustScoreService $trustScoreService
    ): RedirectResponse {
        DB::transaction(function () use ($request, $review, $trustScoreService): void {
            $review->update([
                'status' => ReviewStatus::APPROVED,
                'admin_note' => $request->validated('admin_note'),
                'moderated_at' => now(),
                'moderated_by' => $request->user()->user_id,
            ]);

            $review->loadMissing('agency');
            $trustScoreService->recalculate($review->agency);
        });

        return back()->with('success', 'Review verified! Upgraded to Evidence Verified badge and agency Trust Score recalculated.');
    }

    public function reject(
        ModerateReviewRequest $request,
        Review $review,
        TrustScoreService $trustScoreService
    ): RedirectResponse {
        DB::transaction(function () use ($request, $review, $trustScoreService): void {
            $review->update([
                'status' => ReviewStatus::REJECTED,
                'admin_note' => $request->validated('admin_note'),
                'moderated_at' => now(),
                'moderated_by' => $request->user()->user_id,
            ]);

            $review->loadMissing('agency');
            $trustScoreService->recalculate($review->agency);
        });

        return back()->with('success', 'Review rejected and hidden from public pages. Agency Trust Score recalculated.');
    }
}
