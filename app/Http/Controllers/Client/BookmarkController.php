<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookmarkController extends Controller
{
    public function index(Request $request): View
    {
        $savedAgencies = $request->user()
            ->savedAgencies()
            ->approved()
            ->withCount('approvedReviews')
            ->withAvg('approvedReviews', 'rating')
            ->paginate(9);

        return view('client.saved', [
            'savedAgencies' => $savedAgencies,
        ]);
    }

    public function toggle(Request $request, Agency $agency): RedirectResponse
    {
        abort_unless($agency->isApproved(), 404);

        $result = $request->user()
            ->savedAgencies()
            ->toggle($agency->agency_id);

        $message = count($result['attached']) > 0
            ? "{$agency->agency_name} added to your Saved Agencies."
            : "{$agency->agency_name} removed from your Saved Agencies.";

        return back()->with('success', $message);
    }
}
