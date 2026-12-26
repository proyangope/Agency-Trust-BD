<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Review;
use App\Models\ScamReport;
use App\Services\PrivateDocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class DocumentController extends Controller
{
    public function show(
        Request $request,
        string $type,
        int $id,
        string $field,
        PrivateDocumentService $documentService
    ): Response {
        Gate::authorize('access-admin-portal');

        $respond = static function (string $path, string $downloadName) use ($request, $documentService): Response {
            if ($request->query('preview') === 'json') {
                return response()->json(
                    $documentService->previewPayload($path, $downloadName),
                    200,
                    [
                        'Cache-Control' => 'private, no-store, max-age=0',
                        'X-Content-Type-Options' => 'nosniff',
                    ]
                );
            }

            return $documentService->streamPrivateDocument($path, $downloadName);
        };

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

            return $respond($path, "agency-{$id}-{$field}");
        }

        if ($type === 'review') {
            abort_unless($field === 'proof_doc', 404);

            $review = Review::query()->findOrFail($id);
            abort_unless(filled($review->proof_doc), 404);

            return $respond($review->proof_doc, "review-{$id}-proof");
        }

        if ($type === 'report') {
            abort_unless($field === 'evidence_doc', 404);

            $report = ScamReport::query()->findOrFail($id);
            abort_unless(filled($report->evidence_doc), 404);

            return $respond($report->evidence_doc, "scam-report-{$id}-evidence");
        }

        abort(404);
    }
}
