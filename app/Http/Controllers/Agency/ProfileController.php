<?php

namespace App\Http\Controllers\Agency;

use App\Enums\AgencyStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agency\UpdateAgencyProfileRequest;
use App\Services\PrivateDocumentService;
use App\Support\AgencyOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $agency = $request->user()->agency()->firstOrFail();

        return view('agency.profile', [
            'agency' => $agency,
            'cities' => AgencyOptions::cities(),
            'services' => AgencyOptions::services(),
            'countries' => AgencyOptions::countries(),
        ]);
    }

    public function update(
        UpdateAgencyProfileRequest $request,
        PrivateDocumentService $documentService
    ): RedirectResponse {
        $agency = $request->user()->agency()->firstOrFail();
        $validated = $request->validated();

        DB::transaction(function () use ($request, $agency, $validated, $documentService): void {
            $data = [
                'agency_name' => $validated['agency_name'],
                'city' => $validated['city'],
                'office_address' => $validated['office_address'],
                'google_maps_url' => $validated['google_maps_url'] ?? null,
                'whatsapp_no' => $validated['whatsapp_no'],
                'phone_no' => $validated['phone_no'],
                'description' => $validated['description'] ?? null,
                'services' => array_values($validated['services']),
                'target_countries' => array_values($validated['target_countries']),
                'bmet_rl_no' => $validated['bmet_rl_no'] ?? null,
                'mocat_atab_no' => $validated['mocat_atab_no'] ?? null,
            ];

            if ($request->hasFile('logo')) {
                $data['logo_path'] = $documentService->storePublic(
                    $request->file('logo'),
                    'agency-logos',
                    $agency->logo_path
                );
            }

            $privateDocFields = [
                'trade_license_doc',
                'owner_nid_doc',
                'office_photo_doc',
                'bmet_rl_doc',
                'mocat_atab_doc',
            ];

            foreach ($privateDocFields as $field) {
                if ($request->hasFile($field)) {
                    $data[$field] = $documentService->storePrivate(
                        $request->file($field),
                        'agency-docs',
                        $agency->{$field}
                    );
                }
            }

            if ($agency->status === AgencyStatus::REJECTED) {
                $data['status'] = AgencyStatus::PENDING;
                $data['rejection_reason'] = null;
            }

            $agency->update($data);
        });

        return redirect()->route('agency.profile.edit')
            ->with('success', 'Agency profile and confidential verification papers updated.');
    }
}
