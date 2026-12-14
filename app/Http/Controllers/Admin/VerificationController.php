<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AgencyStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApproveAgencyRequest;
use App\Http\Requests\Admin\RejectAgencyRequest;
use App\Models\Agency;
use App\Services\TrustScoreService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->string('status', AgencyStatus::PENDING->value)->toString();
        $validStatuses = array_map(static fn (AgencyStatus $s): string => $s->value, AgencyStatus::cases());

        if (! in_array($statusFilter, [...$validStatuses, 'ALL'], true)) {
            $statusFilter = AgencyStatus::PENDING->value;
        }

        $agencies = Agency::query()
            ->with('user:user_id,full_name,email,phone')
            ->when($statusFilter !== 'ALL', fn ($q) => $q->where('status', $statusFilter))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.verifications', [
            'agencies' => $agencies,
            'statusFilter' => $statusFilter,
            'statuses' => AgencyStatus::cases(),
        ]);
    }

    public function approve(
        ApproveAgencyRequest $request,
        Agency $agency,
        TrustScoreService $trustScoreService
    ): RedirectResponse {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $agency, $validated, $trustScoreService): void {
            $agency->update([
                'status' => AgencyStatus::APPROVED,
                'base_docs_verified' => (bool) $validated['verify_base_docs'],
                'regulatory_verified' => (bool) ($validated['verify_regulatory'] ?? false),
                'rejection_reason' => null,
                'verified_at' => now(),
                'verified_by' => $request->user()->user_id,
            ]);

            $trustScoreService->recalculate($agency);
        });

        return back()->with('success', "{$agency->agency_name} approved and published to the verified directory (Trust Score: {$agency->trust_score}%).");
    }

    public function reject(
        RejectAgencyRequest $request,
        Agency $agency,
        TrustScoreService $trustScoreService
    ): RedirectResponse {
        DB::transaction(function () use ($request, $agency, $trustScoreService): void {
            $agency->update([
                'status' => AgencyStatus::REJECTED,
                'base_docs_verified' => false,
                'regulatory_verified' => false,
                'rejection_reason' => $request->validated('rejection_reason'),
                'verified_at' => null,
                'verified_by' => $request->user()->user_id,
            ]);

            $trustScoreService->recalculate($agency);
        });

        return back()->with('success', "{$agency->agency_name} has been rejected and removed from public search.");
    }
}
