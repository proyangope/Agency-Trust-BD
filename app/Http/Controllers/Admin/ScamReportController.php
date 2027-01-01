<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AgencyStatus;
use App\Enums\ScamReportStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ScamReportActionRequest;
use App\Models\ScamReport;
use App\Services\TrustScoreService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ScamReportController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->string('status', ScamReportStatus::PENDING->value)->toString();
        $validStatuses = array_map(static fn (ScamReportStatus $s): string => $s->value, ScamReportStatus::cases());

        if (! in_array($statusFilter, [...$validStatuses, 'ALL'], true)) {
            $statusFilter = ScamReportStatus::PENDING->value;
        }

        $reports = ScamReport::query()
            ->with([
                'reporter:user_id,full_name,email,phone,role',
                'agency:agency_id,agency_name,status,trust_score,penalty_deduction',
            ])
            ->when($statusFilter !== 'ALL', fn ($q) => $q->where('status', $statusFilter))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.reports', [
            'reports' => $reports,
            'statusFilter' => $statusFilter,
            'statuses' => ScamReportStatus::cases(),
        ]);
    }

    public function takeAction(
        ScamReportActionRequest $request,
        ScamReport $scamReport,
        TrustScoreService $trustScoreService
    ): RedirectResponse {
        if (in_array($scamReport->status, [ScamReportStatus::ACTION_TAKEN, ScamReportStatus::DISMISSED], true)) {
            return back()->with('warning', 'This scam report has already been resolved and is locked against duplicate actions.');
        }

        $validated = $request->validated();
        $action = $validated['action'];

        DB::transaction(function () use ($request, $scamReport, $validated, $action, $trustScoreService): void {
            $scamReport->loadMissing('agency');
            $agency = $scamReport->agency;

            if ($action === 'MARK_REVIEWED') {
                $scamReport->update([
                    'status' => ScamReportStatus::REVIEWED,
                    'admin_action' => 'MARK_REVIEWED',
                    'admin_note' => $validated['admin_note'],
                    'resolved_at' => null,
                    'resolved_by' => $request->user()->user_id,
                ]);

                return;
            }

            if ($action === 'DEDUCT_SCORE') {
                $deduction = (int) ($validated['deduction_amount'] ?? 20);
                if ($agency) {
                    $agency->update([
                        'penalty_deduction' => min(100, $agency->penalty_deduction + $deduction),
                    ]);
                }
                $reportStatus = ScamReportStatus::ACTION_TAKEN;
            } elseif ($action === 'SUSPEND') {
                if ($agency) {
                    $agency->update([
                        'status' => AgencyStatus::SUSPENDED,
                        'penalty_deduction' => min(100, $agency->penalty_deduction + 20),
                        'rejection_reason' => $validated['admin_note'],
                    ]);
                }
                $reportStatus = ScamReportStatus::ACTION_TAKEN;
            } elseif ($action === 'BLACKLIST') {
                if ($agency) {
                    $agency->update([
                        'status' => AgencyStatus::BLACKLISTED,
                        'penalty_deduction' => 100,
                        'rejection_reason' => $validated['admin_note'],
                    ]);
                }
                $reportStatus = ScamReportStatus::ACTION_TAKEN;
            } else {
                $reportStatus = ScamReportStatus::DISMISSED;
            }

            $scamReport->update([
                'status' => $reportStatus,
                'admin_action' => $action,
                'admin_note' => $validated['admin_note'],
                'resolved_at' => now(),
                'resolved_by' => $request->user()->user_id,
            ]);

            if ($agency) {
                $trustScoreService->recalculate($agency);
            }
        });

        if ($action === 'MARK_REVIEWED') {
            return back()->with('success', 'Scam report marked as Under Investigation (REVIEWED).');
        }

        return back()->with('success', "Scam report action ({$action}) applied and agency Trust Score updated.");
    }
}
