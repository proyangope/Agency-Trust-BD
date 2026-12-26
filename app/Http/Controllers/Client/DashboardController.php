<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Support\AgencyOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if (! $user->isClient()) {
            abort(403, 'Access denied for your account role.');
        }

        $user->load(['studentProfile', 'workerProfile', 'touristProfile']);

        $completion = $user->activeProfileCompletion();

        $recentRequests = $user->consultationLeads()
            ->with(['agency:agency_id,agency_name,logo_path,city,trust_score,status,whatsapp_no,phone_no'])
            ->latest()
            ->limit(5)
            ->get();

        $savedAgencies = $user->savedAgencies()
            ->approved()
            ->withCount('approvedReviews')
            ->withAvg('approvedReviews', 'rating')
            ->limit(4)
            ->get();

        $myReviews = $user->reviews()
            ->with('agency:agency_id,agency_name,logo_path')
            ->latest()
            ->limit(5)
            ->get();

        $myReports = $user->scamReports()
            ->with('agency:agency_id,agency_name')
            ->latest()
            ->limit(5)
            ->get();

        return view('client.dashboard', [
            'user' => $user,
            'completion' => $completion,
            'recentRequests' => $recentRequests,
            'savedAgencies' => $savedAgencies,
            'myReviews' => $myReviews,
            'myReports' => $myReports,
            'countries' => AgencyOptions::countries(),
            'services' => AgencyOptions::services(),
        ]);
    }
}
