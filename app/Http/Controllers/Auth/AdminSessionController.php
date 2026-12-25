<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\EmailOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.admin-login');
    }

    public function store(LoginRequest $request, EmailOtpService $otpService): RedirectResponse
    {
        $request->authenticate();

        $user = $request->user();

        if (! $user || ! $user->isAdmin()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'These credentials do not have administrator access.',
            ]);
        }

        $request->session()->regenerate();

        if (! $user->hasVerifiedEmail()) {
            if (! $otpService->hasActiveUnexpiredOtp($user)) {
                $otpService->issueAndSend($user);
            }

            return redirect()->route('verification.notice')
                ->with('info', 'Please verify your email address before entering the Admin Gatekeeper portal.');
        }

        return redirect()->route('admin.dashboard');
    }
}
