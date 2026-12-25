<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\EmailOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EmailVerificationController extends Controller
{
    public function show(Request $request, EmailOtpService $otpService): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route($user->dashboardRouteName());
        }

        return view('auth.verify-email', [
            'email' => $user->email,
            'cooldownSeconds' => $otpService->cooldownRemainingSeconds($user),
        ]);
    }

    public function verify(Request $request, EmailOtpService $otpService): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route($user->dashboardRouteName());
        }

        $validated = $request->validate([
            'otp' => ['required', 'string', 'digits:6'],
        ], [
            'otp.required' => 'Please enter the 6-digit verification code sent to your email.',
            'otp.digits' => 'The verification code must be exactly 6 numeric digits.',
        ]);

        $result = $otpService->verifyCode($user, (string) $validated['otp']);

        if ($result['status'] === 'verified') {
            return redirect()
                ->intended(route($user->dashboardRouteName()))
                ->with('success', 'Email verified successfully! Welcome to AgencyTrust BD.');
        }

        if (in_array($result['status'], ['missing', 'expired'], true)) {
            return back()->withErrors([
                'otp' => 'Your verification code has expired or is no longer active. Please click "Resend Code".',
            ]);
        }

        if ($result['status'] === 'locked') {
            return back()->withErrors([
                'otp' => 'Too many failed attempts. This code has been invalidated—please click "Resend Code" for a new code.',
            ]);
        }

        $remaining = $result['attempts_left'];

        return back()->withErrors([
            'otp' => 'Incorrect verification code. ' . $remaining . ' ' . Str::plural('attempt', $remaining) . ' remaining.',
        ]);
    }

    public function resend(Request $request, EmailOtpService $otpService): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route($user->dashboardRouteName());
        }

        $cooldownRemaining = $otpService->cooldownRemainingSeconds($user);

        if ($cooldownRemaining > 0) {
            return back()->with(
                'warning',
                "Please wait {$cooldownRemaining} seconds before requesting another verification code."
            );
        }

        $result = $otpService->issueAndSend($user);

        if (! $result['mail_sent']) {
            return back()->with(
                'warning',
                'We could not deliver the verification email right now. Please try "Resend Code" again in a moment.'
            );
        }

        return back()->with('success', 'A new 6-digit verification code has been sent to ' . $user->email . '.');
    }
}
