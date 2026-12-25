<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\EmailOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request, EmailOtpService $otpService): RedirectResponse
    {
        $request->authenticate();

        $user = $request->user();

        if ($user && $user->isAdmin()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Administrator accounts must sign in through the private /admin/login route.',
            ]);
        }

        $request->session()->regenerate();

        if ($user && ! $user->hasVerifiedEmail()) {
            $flashKey = 'info';
            $flashMessage = 'Please verify your email address with the 6-digit code sent to ' . $user->email . '.';

            if (! $otpService->hasActiveUnexpiredOtp($user)) {
                $result = $otpService->issueAndSend($user);
                if (! $result['mail_sent']) {
                    $flashKey = 'warning';
                    $flashMessage = 'Your email is not verified yet, and we could not deliver a code right now. Please click "Resend Code".';
                }
            }

            return redirect()->route('verification.notice')->with($flashKey, $flashMessage);
        }

        if ($user?->isAgency()) {
            return redirect()->intended(route('agency.dashboard'));
        }

        return redirect()->intended(route('client.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $wasAdmin = $request->user()?->isAdmin() ?? false;

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $wasAdmin
            ? redirect()->route('admin.login')
            : redirect()->route('home');
    }
}
