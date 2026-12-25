<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Review;
use App\Models\ScamReport;
use App\Services\PrivateDocumentService;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function show(
        string $type,
        int $id,
        string $field,
        PrivateDocumentService $documentService
    ): StreamedResponse {
        Gate::authorize('access-admin-portal');

        if ($type === 'agency') {
            $allowedFields = [
                'trade_license_doc',
                'owner_nid_doc',
                'office_photo_doc',
                'bmet_rl_doc',
                'mocat_atab_doc',
            ];
            abort_unless(in_array($field, $allowedFields, true), 404);

            $agency = Agency::query()->findOrFail($id);
            $path = $agency->{$field};
            abort_unless(filled($path), 404);

            return $documentService->streamPrivateDocument($path, "agency-{$id}-{$field}");
        }

        if ($type === 'review') {
            abort_unless($field === 'proof_doc', 404);

            $review = Review::query()->findOrFail($id);
            abort_unless(filled($review->proof_doc), 404);

            return $documentService->streamPrivateDocument($review->proof_doc, "review-{$id}-proof");
        }

        if ($type === 'report') {
            abort_unless($field === 'evidence_doc', 404);

            $report = ScamReport::query()->findOrFail($id);
            abort_unless(filled($report->evidence_doc), 404);

            return $documentService->streamPrivateDocument($report->evidence_doc, "scam-report-{$id}-evidence");
        }

        abort(404);
    }
}
