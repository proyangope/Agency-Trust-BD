<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\UpdateStudentProfileRequest;
use App\Http\Requests\Client\UpdateWorkerProfileRequest;
use App\Models\StudentProfile;
use App\Models\WorkerProfile;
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
        $user->load(['studentProfile', 'workerProfile']);

        return view('client.profile', [
            'user' => $user,
            'studentProfile' => $user->studentProfile ?? new StudentProfile(['user_id' => $user->user_id]),
            'workerProfile' => $user->workerProfile ?? new WorkerProfile(['user_id' => $user->user_id]),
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
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isStudent()) {
            /** @var UpdateStudentProfileRequest $formRequest */
            $formRequest = app(UpdateStudentProfileRequest::class);
            $validated = $formRequest->validated();

            DB::transaction(function () use ($user, $validated): void {
                $user->update(Arr::only($validated, ['full_name', 'phone']));

                $profileData = Arr::except($validated, ['full_name', 'phone']);
                $user->studentProfile()->updateOrCreate(
                    ['user_id' => $user->user_id],
                    $profileData
                );
            });

            return redirect()->route('client.profile.edit')
                ->with('success', 'Student profile saved! You can now send 1-click consultation requests.');
        }

        /** @var UpdateWorkerProfileRequest $formRequest */
        $formRequest = app(UpdateWorkerProfileRequest::class);
        $validated = $formRequest->validated();

        DB::transaction(function () use ($user, $validated): void {
            $user->update(Arr::only($validated, ['full_name', 'phone']));

            $profileData = Arr::except($validated, ['full_name', 'phone']);
            $user->workerProfile()->updateOrCreate(
                ['user_id' => $user->user_id],
                $profileData
            );
        });

        return redirect()->route('client.profile.edit')
            ->with('success', 'Worker profile saved! You can now connect with BMET-verified agencies in 1 click.');
    }
}
