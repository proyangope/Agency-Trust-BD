<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\ConsultationLead;
use App\Models\Review;
use App\Models\ScamReport;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PortalController extends Controller
{
    public function directory(Request $request)
    {
        $agencies = Agency::query()
            ->where('status', 'APPROVED')
            ->when($request->q, fn ($query) => $query->where('agency_name', 'like', '%'.$request->q.'%'))
            ->when($request->country, fn ($query) => $query->whereJsonContains('target_countries', $request->country))
            ->when($request->service, fn ($query) => $query->whereJsonContains('services', $request->service))
            ->when($request->city, fn ($query) => $query->where('office_address', 'like', '%'.$request->city.'%'))
            ->when($request->bmet, fn ($query) => $query->whereNotNull('bmet_rl_no'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('agencies.index', compact('agencies'));
    }

    public function agencyProfile(Agency $agency)
    {
        abort_unless($agency->status === 'APPROVED', 404);
        $agency->load(['reviews' => fn ($query) => $query->where('status', 'APPROVED')->latest()]);

        return view('agencies.show', compact('agency'));
    }

    public function dashboard()
    {
        $user = Auth::user();
        abort_if($user->role === 'AGENCY' || $user->role === 'ADMIN', 403);
        $profile = $user->role === 'STUDENT' ? $user->studentProfile : $user->workerProfile;
        $completed = 0;
        if ($profile) {
            $fields = $user->role === 'STUDENT'
                ? ['target_country', 'expected_intake', 'budget', 'intended_major', 'latest_degree', 'ssc_gpa', 'hsc_gpa', 'cgpa', 'test_type', 'ielts_score', 'study_gap', 'passport_status', 'current_city']
                : ['preferred_country', 'job_skill', 'experience', 'passport_status'];
            $completed = (int) round((collect($fields)->filter(fn ($field) => filled($profile->{$field}))->count() / count($fields)) * 100);
        }
        $requests = ConsultationLead::where('client_user_id', $user->id)->latest()->take(5)->get();
        $saved = Agency::whereIn('id', DB::table('saved_agencies')->where('user_id', $user->id)->pluck('agency_id'))->get();

        return view('portals.client-dashboard', compact('user', 'profile', 'completed', 'requests', 'saved'));
    }

    public function profile()
    {
        $user = Auth::user();

        return view('portals.profile', ['profile' => $user->role === 'STUDENT' ? $user->studentProfile : $user->workerProfile]);
    }

    public function updateStudentProfile(Request $request)
    {
        abort_unless(Auth::user()->role === 'STUDENT', 403);
        $data = $request->validate([
            'target_country' => 'nullable|string|max:100',
            'expected_intake' => 'nullable|string|max:100',
            'budget' => 'nullable|numeric',
            'intended_major' => 'nullable|string|max:100',
            'funding_interest' => 'nullable|string|max:100',
            'latest_degree' => 'nullable|string|max:100',
            'institution_name' => 'nullable|string|max:255',
            'ssc_gpa' => 'nullable|numeric',
            'hsc_gpa' => 'nullable|numeric',
            'cgpa' => 'nullable|numeric',
            'graduation_year' => 'nullable|integer',
            'test_type' => 'nullable|string|max:100',
            'ielts_score' => 'nullable|numeric',
            'moi_status' => 'nullable|string|max:100',
            'study_gap' => 'nullable|string|max:100',
            'current_occupation' => 'nullable|string|max:100',
            'passport_status' => 'nullable|string|max:100',
            'current_city' => 'nullable|string|max:255',
            'additional_notes' => 'nullable|string',
        ]);
        Auth::user()->studentProfile()->updateOrCreate(['user_id' => Auth::id()], $data);

        return back()->with('success', 'Student profile updated.');
    }

    public function updateWorkerProfile(Request $request)
    {
        abort_unless(Auth::user()->role === 'WORKER', 403);
        $data = $request->validate([
            'preferred_country' => 'required|string|max:100',
            'job_skill' => 'required|string|max:100',
            'experience' => 'required|string|max:100',
            'passport_status' => 'required|string|max:100',
        ]);
        Auth::user()->workerProfile()->updateOrCreate(['user_id' => Auth::id()], $data);

        return back()->with('success', 'Worker profile updated.');
    }

    public function myRequests()
    {
        $requests = ConsultationLead::where('client_user_id', Auth::id())->with('agency')->latest()->get();

        return view('portals.requests', compact('requests'));
    }

    public function saved()
    {
        $ids = DB::table('saved_agencies')->where('user_id', Auth::id())->pluck('agency_id');
        $agencies = Agency::whereIn('id', $ids)->where('status', 'APPROVED')->get();

        return view('portals.saved', compact('agencies'));
    }

    public function toggleSaved(Agency $agency)
    {
        $record = DB::table('saved_agencies')->where('user_id', Auth::id())->where('agency_id', $agency->id);
        if ($record->exists()) {
            $record->delete();

            return back()->with('success', 'Agency removed from saved list.');
        }
        DB::table('saved_agencies')->insert(['user_id' => Auth::id(), 'agency_id' => $agency->id, 'created_at' => now(), 'updated_at' => now()]);

        return back()->with('success', 'Agency saved.');
    }

    public function requestConsultation(Agency $agency)
    {
        abort_unless(in_array(Auth::user()->role, ['STUDENT', 'WORKER']), 403);
        ConsultationLead::firstOrCreate([
            'client_user_id' => Auth::id(),
            'agency_id' => $agency->id,
        ], [
            'client_type' => Auth::user()->role,
        ]);

        return back()->with('success', 'Your free consultation request was sent.');
    }

    public function submitReview(Request $request, Agency $agency)
    {
        abort_if(SiteSetting::value('enable_public_reviews', '1') !== '1', 403);
        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string|max:2000',
            'proof_doc' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);
        $proofPath = isset($data['proof_doc'])
            ? $request->file('proof_doc')->store('review-evidence', 'local')
            : null;
        unset($data['proof_doc']);
        $review = Review::create([
            ...$data,
            'client_user_id' => Auth::id(),
            'agency_id' => $agency->id,
            'proof_doc' => $proofPath,
        ]);

        return back()->with('success', 'Review submitted for admin verification.');
    }

    public function submitReport(Request $request, Agency $agency)
    {
        abort_if(SiteSetting::value('enable_scam_reports', '1') !== '1', 403);
        $data = $request->validate([
            'reason' => 'required|string|max:3000',
            'evidence_doc' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);
        $evidencePath = isset($data['evidence_doc'])
            ? $request->file('evidence_doc')->store('scam-evidence', 'local')
            : null;
        unset($data['evidence_doc']);
        ScamReport::create([...$data, 'reporter_user_id' => Auth::id(), 'agency_id' => $agency->id, 'evidence_doc' => $evidencePath]);

        return back()->with('success', 'Scam report submitted securely.');
    }

    public function agencyDashboard()
    {
        abort_unless(Auth::user()->role === 'AGENCY', 403);
        $agency = Auth::user()->agency;
        $leads = $agency?->leads()->latest()->take(5)->get() ?? collect();

        return view('portals.agency-dashboard', compact('agency', 'leads'));
    }

    public function agencyProfileEdit()
    {
        abort_unless(Auth::user()->role === 'AGENCY', 403);

        return view('portals.agency-profile', ['agency' => Auth::user()->agency]);
    }

    public function updateAgencyProfile(Request $request)
    {
        abort_unless(Auth::user()->role === 'AGENCY', 403);
        $data = $request->validate([
            'agency_name' => 'required|string|max:255',
            'office_address' => 'nullable|string|max:1000',
            'maps_link' => 'nullable|url',
            'whatsapp_no' => 'nullable|string|max:30',
            'phone' => 'nullable|string|max:30',
            'services' => 'nullable|array',
            'target_countries' => 'nullable|array',
            'bmet_rl_no' => 'nullable|string|max:100',
            'trade_license_doc' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'owner_nid_doc' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'office_photo_doc' => 'nullable|image|max:10240',
            'regulatory_doc' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);
        $agency = Auth::user()->agency;
        foreach (['trade_license_doc', 'owner_nid_doc', 'office_photo_doc', 'regulatory_doc'] as $documentField) {
            if ($request->hasFile($documentField)) {
                if ($agency->{$documentField}) {
                    Storage::disk('local')->delete($agency->{$documentField});
                }
                $data[$documentField] = $request->file($documentField)->store('agency-verification', 'local');
            }
        }
        $agency->update($data);

        return back()->with('success', 'Agency profile updated.');
    }

    public function agencyLeads()
    {
        abort_unless(Auth::user()->role === 'AGENCY', 403);
        $leads = Auth::user()->agency->leads()->with('client')->latest()->get();

        return view('portals.agency-leads', compact('leads'));
    }

    public function updateLeadStatus(Request $request, ConsultationLead $lead)
    {
        $agency = Auth::user()->agency;
        abort_unless(Auth::user()->role === 'AGENCY' && $agency && $agency->id === $lead->agency_id, 403);
        $request->validate(['status' => 'required|in:NEW,VIEWED,CONTACTED']);
        $lead->update(['status' => $request->status]);

        return back()->with('success', 'Lead status updated.');
    }

    public function agencyReviews()
    {
        abort_unless(Auth::user()->role === 'AGENCY', 403);
        $reviews = Auth::user()->agency->reviews()->with('client')->latest()->get();

        return view('portals.agency-reviews', compact('reviews'));
    }

    public function replyToReview(Request $request, Review $review)
    {
        abort_unless(Auth::user()->role === 'AGENCY' && Auth::user()->agency->id === $review->agency_id, 403);
        $data = $request->validate(['agency_reply' => 'required|string|max:2000']);
        $review->update($data);

        return back()->with('success', 'Official reply published.');
    }
}
