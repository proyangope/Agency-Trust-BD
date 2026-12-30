<?php

namespace App\Services;

use App\Enums\LeadStatus;
use App\Enums\ReviewStatus;
use App\Models\Agency;
use Illuminate\Support\Facades\DB;

class TrustScoreService
{
    /**
     * Calculate and return the detailed Trust Score breakdown matching the PRD formula:
     * - Base Document Verification: +50%
     * - Regulatory Licenses (BMET RL or MoCAT/ATAB): +20%
     * - Verified Positive Reviews (4-5 star approved): +20% (5% each, capped at 20%)
     * - Lead Response Activity (Contacted / Total Leads): +10%
     * - Scam / Compliance Penalty: -penalty_deduction
     *
     * @return array{
     *     base_docs: int,
     *     regulatory: int,
     *     positive_reviews: int,
     *     lead_response: int,
     *     penalty: int,
     *     total: int
     * }
     */
    public function breakdown(Agency $agency): array
    {
        $baseDocs = $agency->base_docs_verified ? 50 : 0;
        $regulatory = $agency->regulatory_verified ? 20 : 0;

        $positiveReviewCount = $agency->reviews()
            ->where('status', ReviewStatus::APPROVED)
            ->where('rating', '>=', 4)
            ->distinct('client_user_id')
            ->count('client_user_id');
        $positiveReviews = min(20, $positiveReviewCount * 5);

        $totalLeads = $agency->leads()->count();
        $contactedLeads = $agency->leads()
            ->where('status', LeadStatus::CONTACTED)
            ->count();
        $leadResponse = $totalLeads > 0
            ? (int) round(($contactedLeads / $totalLeads) * 10)
            : 0;

        $penalty = (int) $agency->penalty_deduction;

        $total = max(0, min(100, $baseDocs + $regulatory + $positiveReviews + $leadResponse - $penalty));

        return [
            'base_docs' => $baseDocs,
            'regulatory' => $regulatory,
            'positive_reviews' => $positiveReviews,
            'lead_response' => $leadResponse,
            'penalty' => $penalty,
            'total' => $total,
        ];
    }

    public function recalculate(Agency $agency): int
    {
        return DB::transaction(function () use ($agency): int {
            $fresh = Agency::query()->lockForUpdate()->findOrFail($agency->agency_id);
            $breakdown = $this->breakdown($fresh);

            $fresh->update(['trust_score' => $breakdown['total']]);
            $agency->trust_score = $breakdown['total'];

            return $breakdown['total'];
        });
    }
}
