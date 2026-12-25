<?php

namespace App\Http\Controllers\Auth;

use App\Enums\AgencyStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Agency;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\WorkerProfile;
use App\Services\EmailOtpService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register', [
            'roles' => UserRole::registerable(),
        ]);
    }

    public function store(RegisterRequest $request, EmailOtpService $otpService): RedirectResponse
    {
        $validated = $request->validated();
        $role = UserRole::from($validated['role']);

        $user = DB::transaction(function () use ($validated, $role): User {
            $user = User::create([
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password_hash' => $validated['password'],
                'role' => $role,
            ]);

            if ($role === UserRole::STUDENT) {
                StudentProfile::create(['user_id' => $user->user_id]);
            } elseif ($role === UserRole::WORKER) {
                WorkerProfile::create(['user_id' => $user->user_id]);
            } elseif ($role === UserRole::AGENCY) {
                Agency::create([
                    'user_id' => $user->user_id,
                    'agency_name' => $validated['agency_name'],
                    'whatsapp_no' => $validated['phone'],
                    'phone_no' => $validated['phone'],
                    'status' => AgencyStatus::PENDING,
                    'trust_score' => 0,
                ]);
            }

            return $user;
        });

        event(new Registered($user));

        $otpResult = $otpService->issueAndSend($user);

        Auth::login($user);

        if (! $otpResult['mail_sent']) {
            return redirect()
                ->route('verification.notice')
                ->with('warning', 'Account created, but we could not send the verification email right now. Please click "Resend Code" to try again.');
        }

        return redirect()
            ->route('verification.notice')
            ->with('info', 'Account created! Enter the 6-digit verification code sent to ' . $user->email . '.');
    }
}
