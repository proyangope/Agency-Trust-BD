<?php

namespace App\Http\Controllers\Client;

use App\Enums\ScamReportStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\StoreScamReportRequest;
use App\Models\Agency;
use App\Models\ScamReport;
use App\Services\PrivateDocumentService;
use Illuminate\Http\RedirectResponse;

class ScamReportController extends Controller
{
    public function store(
        StoreScamReportRequest $request,
        Agency $agency,
        PrivateDocumentService $documentService
    ): RedirectResponse {
        $validated = $request->validated();

        $evidencePath = $request->hasFile('evidence_doc')
            ? $documentService->storePrivate($request->file('evidence_doc'), 'scam-evidence')
            : null;

        ScamReport::create([
            'reporter_user_id' => $request->user()->user_id,
            'agency_id' => $agency->agency_id,
            'reason' => $validated['reason'],
            'evidence_doc' => $evidencePath,
            'status' => ScamReportStatus::PENDING,
        ]);

        return redirect()->route('agencies.show', $agency)
            ->with('success', 'Scam report submitted securely. Our Admin team will privately review your evidence and take action.');
    }
}
