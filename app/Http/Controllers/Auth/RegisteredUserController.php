<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\EmailOtpService;
use Illuminate\Http\RedirectResponse;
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

        $result = $otpService->createPendingRegistration(
            $validated,
            $request->session()->get('pending_registration_token')
        );

        $request->session()->put('pending_registration_token', $result['pending']->token);

        if (! $result['mail_sent']) {
            return redirect()
                ->route('verification.notice')
                ->with('warning', 'We could not send the verification email to ' . $result['pending']->email . ' right now. Please click "Resend Code" or check your email address.');
        }

        return redirect()
            ->route('verification.notice')
            ->with('info', 'Enter the 6-digit verification code sent to ' . $result['pending']->email . ' to complete your registration.');
    }
}
