<?php

namespace App\Services;

use App\Mail\EmailVerificationOtpMail;
use App\Models\EmailVerificationOtp;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailOtpService
{
    public const OTP_TTL_MINUTES = 10;

    public const RESEND_COOLDOWN_SECONDS = 60;

    public const MAX_ATTEMPTS = 5;

    /**
     * Issue a fresh 6-digit OTP for the user and attempt email delivery safely.
     *
     * @return array{otp: EmailVerificationOtp, mail_sent: bool}
     */
    public function issueAndSend(User $user): array
    {
        $code = (string) random_int(100000, 999999);

        $otp = DB::transaction(function () use ($user, $code): EmailVerificationOtp {
            EmailVerificationOtp::where('user_id', $user->user_id)->delete();

            return EmailVerificationOtp::create([
                'user_id' => $user->user_id,
                'otp_hash' => Hash::make($code),
                'expires_at' => now()->addMinutes(self::OTP_TTL_MINUTES),
                'attempts' => 0,
                'sent_at' => now(),
            ]);
        });

        $mailSent = true;

        try {
            Mail::to($user->email)->send(new EmailVerificationOtpMail($user, $code, self::OTP_TTL_MINUTES));
        } catch (\Throwable $e) {
            $mailSent = false;

            Log::warning('Failed to send email verification OTP.', [
                'user_id' => $user->user_id,
                'email' => $user->email,
                'error' => $e->getMessage(),
            ]);
        }

        return [
            'otp' => $otp,
            'mail_sent' => $mailSent,
        ];
    }

    /**
     * Verify a 6-digit OTP against the user's latest code, enforcing expiration and attempt limits.
     *
     * @return array{status: 'verified'|'missing'|'expired'|'locked'|'invalid', attempts_left: int}
     */
    public function verifyCode(User $user, string $code): array
    {
        $otp = EmailVerificationOtp::where('user_id', $user->user_id)
            ->latest('id')
            ->first();

        if (! $otp) {
            return ['status' => 'missing', 'attempts_left' => 0];
        }

        if ($otp->isExpired()) {
            EmailVerificationOtp::where('user_id', $user->user_id)->delete();

            return ['status' => 'expired', 'attempts_left' => 0];
        }

        if (! Hash::check($code, $otp->otp_hash)) {
            $otp->increment('attempts');
            $attempts = (int) $otp->fresh()->attempts;

            if ($attempts >= self::MAX_ATTEMPTS) {
                EmailVerificationOtp::where('user_id', $user->user_id)->delete();

                return ['status' => 'locked', 'attempts_left' => 0];
            }

            return [
                'status' => 'invalid',
                'attempts_left' => max(0, self::MAX_ATTEMPTS - $attempts),
            ];
        }

        DB::transaction(function () use ($user): void {
            $user->forceFill(['email_verified_at' => now()])->save();
            EmailVerificationOtp::where('user_id', $user->user_id)->delete();
        });

        return ['status' => 'verified', 'attempts_left' => 0];
    }

    public function cooldownRemainingSeconds(User $user): int
    {
        $latest = EmailVerificationOtp::where('user_id', $user->user_id)
            ->latest('id')
            ->first();

        if (! $latest || ! $latest->sent_at) {
            return 0;
        }

        $elapsed = max(0, now()->getTimestamp() - $latest->sent_at->getTimestamp());

        return max(0, self::RESEND_COOLDOWN_SECONDS - $elapsed);
    }

    public function hasActiveUnexpiredOtp(User $user): bool
    {
        return EmailVerificationOtp::where('user_id', $user->user_id)
            ->where('expires_at', '>', now())
            ->exists();
    }
}
