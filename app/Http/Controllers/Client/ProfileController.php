<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\UpdateStudentProfileRequest;
use App\Http\Requests\Client\UpdateTouristProfileRequest;
use App\Http\Requests\Client\UpdateWorkerProfileRequest;
use App\Models\StudentProfile;
use App\Models\TouristProfile;
use App\Models\WorkerProfile;
use App\Services\PrivateDocumentService;
use App\Support\AgencyOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $user->load(['studentProfile', 'workerProfile', 'touristProfile']);

        return view('client.profile', [
            'user' => $user,
            'studentProfile' => $user->studentProfile ?? new StudentProfile(['user_id' => $user->user_id]),
            'workerProfile' => $user->workerProfile ?? new WorkerProfile(['user_id' => $user->user_id]),
            'touristProfile' => $user->touristProfile ?? new TouristProfile(['user_id' => $user->user_id]),
            'completion' => $user->activeProfileCompletion(),
            'countries' => AgencyOptions::countries(),
            'fundingOptions' => AgencyOptions::studentFundingOptions(),
            'degrees' => AgencyOptions::studentDegrees(),
            'englishTests' => AgencyOptions::englishTests(),
            'moiStatuses' => AgencyOptions::moiStatuses(),
            'studyGaps' => AgencyOptions::studyGaps(),
            'occupations' => AgencyOptions::occupations(),
            'studentPassportStatuses' => AgencyOptions::studentPassportStatuses(),
            'jobSkills' => AgencyOptions::jobSkills(),
            'workerExperiences' => AgencyOptions::workerExperiences(),
            'workerPassportStatuses' => AgencyOptions::workerPassportStatuses(),
            'touristPurposes' => AgencyOptions::touristPurposes(),
            'touristPassportStatuses' => AgencyOptions::touristPassportStatuses(),
        ]);
    }

    public function update(Request $request, PrivateDocumentService $documentService): RedirectResponse
    {
        $user = $request->user();

        if ($user->isStudent()) {
            /** @var UpdateStudentProfileRequest $formRequest */
            $formRequest = app(UpdateStudentProfileRequest::class);
            $this->persistProfile($request, $user, $formRequest->validated(), $user->studentProfile(), $documentService);

            return redirect()->route('client.profile.edit')
                ->with('success', 'Student profile saved! You can now send 1-click consultation requests.');
        }

        if ($user->isTourist()) {
            /** @var UpdateTouristProfileRequest $formRequest */
            $formRequest = app(UpdateTouristProfileRequest::class);
            $this->persistProfile($request, $user, $formRequest->validated(), $user->touristProfile(), $documentService);

            return redirect()->route('client.profile.edit')
                ->with('success', 'Tourist profile saved! You can now connect with MoCAT-verified agencies in 1 click.');
        }

        /** @var UpdateWorkerProfileRequest $formRequest */
        $formRequest = app(UpdateWorkerProfileRequest::class);
        $this->persistProfile($request, $user, $formRequest->validated(), $user->workerProfile(), $documentService);

        return redirect()->route('client.profile.edit')
            ->with('success', 'Worker profile saved! You can now connect with BMET-verified agencies in 1 click.');
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function persistProfile(
        Request $request,
        \App\Models\User $user,
        array $validated,
        \Illuminate\Database\Eloquent\Relations\HasOne $relation,
        PrivateDocumentService $documentService
    ): void {
        DB::transaction(function () use ($request, $user, $validated, $relation, $documentService): void {
            $userUpdates = Arr::only($validated, ['full_name', 'phone']);
            if ($request->hasFile('avatar')) {
                $userUpdates['avatar_path'] = $documentService->storePublic(
                    $request->file('avatar'),
                    'user-avatars',
                    $user->avatar_path
                );
            }

            $user->update($userUpdates);

            $profileData = Arr::except($validated, ['full_name', 'phone', 'avatar']);
            $relation->updateOrCreate(
                ['user_id' => $user->user_id],
                $profileData
            );
        });
    }
}
