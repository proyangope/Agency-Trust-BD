<?php

namespace App\Http\Controllers\Agency;

use App\Enums\LeadStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agency\UpdateLeadStatusRequest;
use App\Models\ConsultationLead;
use App\Services\TrustScoreService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function index(Request $request): View
    {
        $agency = $request->user()->agency()->firstOrFail();

        $statusFilter = $request->string('status')->toString();
        $typeFilter = $request->string('client_type')->toString();

        $leads = $agency->leads()
            ->with('client:user_id,full_name,email,phone,avatar_path')
            ->when(in_array($statusFilter, ['NEW', 'VIEWED', 'CONTACTED'], true), fn ($q) => $q->where('status', $statusFilter))
            ->when(in_array($typeFilter, ['STUDENT', 'WORKER', 'TOURIST'], true), fn ($q) => $q->where('client_type', $typeFilter))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('agency.leads.index', [
            'agency' => $agency,
            'leads' => $leads,
            'statusFilter' => $statusFilter,
            'typeFilter' => $typeFilter,
        ]);
    }

    public function show(Request $request, ConsultationLead $lead): View
    {
        Gate::authorize('view', $lead);

        // Two-Way Lead Sync: opening a NEW lead automatically marks it VIEWED for the client
        if ($lead->status === LeadStatus::NEW) {
            $lead->update([
                'status' => LeadStatus::VIEWED,
                'viewed_at' => now(),
            ]);
        }

        $lead->load([
            'client:user_id,full_name,email,phone,role,avatar_path',
            'client.studentProfile',
            'client.workerProfile',
            'client.touristProfile',
        ]);

        return view('agency.leads.show', [
            'lead' => $lead,
            'snapshot' => $lead->profile_snapshot ?? [],
        ]);
    }

    public function updateStatus(
        UpdateLeadStatusRequest $request,
        ConsultationLead $lead,
        TrustScoreService $trustScoreService
    ): RedirectResponse {
        Gate::authorize('updateStatus', $lead);

        $newStatus = LeadStatus::from($request->validated('status'));

        DB::transaction(function () use ($lead, $newStatus, $trustScoreService): void {
            $updates = ['status' => $newStatus];

            if ($lead->viewed_at === null) {
                $updates['viewed_at'] = now();
            }

            if ($newStatus === LeadStatus::CONTACTED && $lead->contacted_at === null) {
                $updates['contacted_at'] = now();
            }

            $lead->update($updates);
            $lead->loadMissing('agency');
            $trustScoreService->recalculate($lead->agency);
        });

        return back()->with('success', "Lead marked as {$newStatus->agencyLabel()}. Client dashboard synced.");
    }
}
