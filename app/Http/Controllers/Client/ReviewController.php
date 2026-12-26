<?php

namespace App\Http\Controllers\Client;

use App\Enums\ReviewStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\StoreReviewRequest;
use App\Models\Agency;
use App\Models\Review;
use App\Services\PrivateDocumentService;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function store(
        StoreReviewRequest $request,
        Agency $agency,
        PrivateDocumentService $documentService
    ): RedirectResponse {
        abort_unless($agency->isApproved(), 404);

        $validated = $request->validated();
        $proofPath = $documentService->storePrivate($request->file('proof_doc'), 'review-proofs');

        Review::create([
            'client_user_id' => $request->user()->user_id,
            'agency_id' => $agency->agency_id,
            'country' => $validated['country'],
            'rating' => $validated['rating'],
            'review_text' => $validated['review_text'],
            'proof_doc' => $proofPath,
            'status' => ReviewStatus::PENDING,
        ]);

        return redirect()->route('agencies.show', $agency)
            ->with('success', 'Your review is now published publicly as Unverified! Once an Admin verifies your Proof of Service, it will receive the Evidence Verified badge.');
    }
}
