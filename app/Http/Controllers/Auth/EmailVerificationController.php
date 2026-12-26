<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PendingRegistration;
use App\Services\EmailOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EmailVerificationController extends Controller
{
    public function show(Request $request, EmailOtpService $otpService): Response|RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            if ($user->hasVerifiedEmail()) {
                return redirect()->route($user->dashboardRouteName());
            }

            return response()
                ->view('auth.verify-email', [
                    'email' => $user->email,
                    'cooldownSeconds' => $otpService->cooldownRemainingSeconds($user),
                ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache');
        }

        $pending = $this->resolvePendingRegistration($request);

        if (! $pending) {
            return redirect()
                ->route('register')
                ->with('info', 'Please complete the registration form to receive your 6-digit verification code.');
        }

        return response()
            ->view('auth.verify-email', [
                'email' => $pending->email,
                'cooldownSeconds' => $otpService->pendingCooldownRemainingSeconds($pending),
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    public function verify(Request $request, EmailOtpService $otpService): RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            return $this->verifyExistingUser($request, $otpService);
        }

        $pending = $this->resolvePendingRegistration($request);

        if (! $pending) {
            return redirect()
                ->route('register')
                ->with('warning', 'Your registration session expired. Please submit the registration form again.');
        }

        $validated = $this->validateOtp($request);
        $result = $otpService->verifyPendingRegistration($pending, (string) $validated['otp']);

        if ($result['status'] === 'verified' && $result['user']) {
            $verifiedUser = $result['user'];
            $request->session()->forget('pending_registration_token');

            Auth::login($verifiedUser);
            $request->session()->regenerate();

            return redirect()
                ->intended(route($verifiedUser->dashboardRouteName()))
                ->with('success', 'Email verified successfully! Your AgencyTrust BD account is now active.');
        }

        if ($result['status'] === 'conflict') {
            $request->session()->forget('pending_registration_token');

            return redirect()
                ->route('register')
                ->withErrors(['email' => $result['message']]);
        }

        if ($result['status'] === 'expired') {
            $request->session()->forget('pending_registration_token');

            return redirect()
                ->route('register')
                ->withErrors(['otp' => 'Your verification code has expired. Please register again to receive a fresh 6-digit code.']);
        }

        if ($result['status'] === 'locked') {
            $request->session()->forget('pending_registration_token');

            return redirect()
                ->route('register')
                ->withErrors(['otp' => 'Too many failed verification attempts. Please submit the registration form again for a new code.']);
        }

        $remaining = $result['attempts_left'];

        return back()->withErrors([
            'otp' => 'Incorrect verification code. ' . $remaining . ' ' . Str::plural('attempt', $remaining) . ' remaining.',
        ]);
    }

    public function resend(Request $request, EmailOtpService $otpService): RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            return $this->resendForExistingUser($request, $otpService);
        }

        $pending = $this->resolvePendingRegistration($request);

        if (! $pending) {
            return redirect()
                ->route('register')
                ->with('warning', 'Your registration session expired. Please register again to receive a new code.');
        }

        $cooldownRemaining = $otpService->pendingCooldownRemainingSeconds($pending);

        if ($cooldownRemaining > 0) {
            return back()->with(
                'warning',
                "Please wait {$cooldownRemaining} seconds before requesting another verification code."
            );
        }

        $result = $otpService->resendPendingOtp($pending);

        if (! $result['mail_sent']) {
            return back()->with(
                'warning',
                'We could not deliver the verification email right now. Please try "Resend Code" again in a moment.'
            );
        }

        return back()->with('success', 'A new 6-digit verification code has been sent to ' . $pending->email . '.');
    }

    private function resolvePendingRegistration(Request $request): ?PendingRegistration
    {
        $token = $request->session()->get('pending_registration_token');

        if (! is_string($token) || $token === '') {
            return null;
        }

        return PendingRegistration::where('token', $token)->first();
    }

    /**
     * @return array{otp: string}
     */
    private function validateOtp(Request $request): array
    {
        return $request->validate([
            'otp' => ['required', 'string', 'digits:6'],
        ], [
            'otp.required' => 'Please enter the 6-digit verification code sent to your email.',
            'otp.digits' => 'The verification code must be exactly 6 numeric digits.',
        ]);
    }

    private function verifyExistingUser(Request $request, EmailOtpService $otpService): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route($user->dashboardRouteName());
        }

        $validated = $this->validateOtp($request);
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

    private function resendForExistingUser(Request $request, EmailOtpService $otpService): RedirectResponse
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
