<?php

namespace App\Http\Controllers\Client;

use App\Enums\LeadStatus;
use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\ConsultationLead;
use App\Notifications\NewConsultationLeadNotification;
use App\Services\TrustScoreService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function index(Request $request): View
    {
        $leads = $request->user()
            ->consultationLeads()
            ->with(['agency:agency_id,agency_name,logo_path,city,office_address,whatsapp_no,phone_no,trust_score,bmet_rl_no,regulatory_verified'])
            ->latest()
            ->paginate(10);

        return view('client.requests', [
            'leads' => $leads,
        ]);
    }

    public function store(Request $request, Agency $agency, TrustScoreService $trustScoreService): RedirectResponse
    {
        abort_unless($agency->isApproved(), 404);

        $user = $request->user();
        $user->load(['studentProfile', 'workerProfile', 'touristProfile']);

        if ($user->isStudent()) {
            $profile = $user->studentProfile;
            if (! $profile || ! $profile->isReadyForConsultation()) {
                return redirect()->route('client.profile.edit')
                    ->with('warning', 'Please complete your Student Profile before sending a 1-click consultation request.');
            }
            $profile->setRelation('user', $user);
            $snapshot = $profile->toLeadSnapshot();
        } elseif ($user->isTourist()) {
            $profile = $user->touristProfile;
            if (! $profile || ! $profile->isReadyForConsultation()) {
                return redirect()->route('client.profile.edit')
                    ->with('warning', 'Please complete your Tourist Profile before sending a 1-click consultation request.');
            }
            $profile->setRelation('user', $user);
            $snapshot = $profile->toLeadSnapshot();
        } else {
            $profile = $user->workerProfile;
            if (! $profile || ! $profile->isReadyForConsultation()) {
                return redirect()->route('client.profile.edit')
                    ->with('warning', 'Please complete your 5-field Worker Profile before sending a 1-click consultation request.');
            }
            $profile->setRelation('user', $user);
            $snapshot = $profile->toLeadSnapshot();
        }

        $existing = ConsultationLead::query()
            ->where('client_user_id', $user->user_id)
            ->where('agency_id', $agency->agency_id)
            ->first();

        if ($existing) {
            return redirect()->route('agencies.show', $agency)
                ->with('info', 'You have already sent a consultation request to this agency. Current status: ' . $existing->status->clientLabel() . '.');
        }

        $lead = DB::transaction(function () use ($user, $agency, $snapshot, $trustScoreService): ConsultationLead {
            $lead = ConsultationLead::create([
                'client_user_id' => $user->user_id,
                'agency_id' => $agency->agency_id,
                'client_type' => $user->role,
                'status' => LeadStatus::NEW,
                'profile_snapshot' => $snapshot,
            ]);

            $trustScoreService->recalculate($agency);

            return $lead;
        });

        $agency->load('user');
        if ($agency->user) {
            $agency->user->notify(new NewConsultationLeadNotification($lead));
        }

        return redirect()->route('client.requests.index')
            ->with('success', "Your profile was sent to {$agency->agency_name}! Track live agency response status below.");
    }
}
