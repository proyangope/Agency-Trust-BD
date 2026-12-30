<?php

namespace App\Services;

use App\Enums\AgencyStatus;
use App\Enums\UserRole;
use App\Mail\EmailVerificationOtpMail;
use App\Models\Agency;
use App\Models\EmailVerificationOtp;
use App\Models\PendingRegistration;
use App\Models\StudentProfile;
use App\Models\TouristProfile;
use App\Models\User;
use App\Models\WorkerProfile;
use Carbon\CarbonInterface;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EmailOtpService
{
    public const OTP_TTL_MINUTES = 10;

    public const RESEND_COOLDOWN_SECONDS = 60;

    public const MAX_ATTEMPTS = 5;

    /**
     * Create (or replace) a pending registration record and send its 6-digit OTP email.
     *
     * @param  array<string, mixed>  $validated
     * @return array{pending: PendingRegistration, mail_sent: bool}
     */
    public function createPendingRegistration(array $validated, ?string $previousToken = null): array
    {
        $code = (string) random_int(100000, 999999);
        $email = (string) $validated['email'];
        $phone = isset($validated['phone']) ? (string) $validated['phone'] : null;

        $pending = DB::transaction(function () use ($validated, $previousToken, $code, $email, $phone): PendingRegistration {
            PendingRegistration::query()
                ->where(function ($query) use ($previousToken, $email, $phone): void {
                    if ($previousToken) {
                        $query->orWhere('token', $previousToken);
                    }
                    $query->orWhere('email', $email);
                    if ($phone) {
                        $query->orWhere('phone', $phone);
                    }
                })
                ->delete();

            return PendingRegistration::create([
                'token' => Str::random(64),
                'email' => $email,
                'phone' => $phone,
                'payload' => [
                    'full_name' => (string) $validated['full_name'],
                    'email' => $email,
                    'phone' => $phone,
                    'role' => (string) $validated['role'],
                    'agency_name' => $validated['agency_name'] ?? null,
                    'password_hash' => Hash::make((string) $validated['password']),
                ],
                'otp_hash' => Hash::make($code),
                'expires_at' => now()->addMinutes(self::OTP_TTL_MINUTES),
                'attempts' => 0,
                'sent_at' => now(),
            ]);
        });

        $mailSent = $this->deliverOtpEmail(
            $pending->email,
            (string) ($pending->payload['full_name'] ?? 'there'),
            $code,
            ['pending_id' => $pending->id]
        );

        return [
            'pending' => $pending,
            'mail_sent' => $mailSent,
        ];
    }

    /**
     * Re-issue a fresh 6-digit OTP for an existing pending registration.
     *
     * @return array{pending: PendingRegistration, mail_sent: bool}
     */
    public function resendPendingOtp(PendingRegistration $pending): array
    {
        $code = (string) random_int(100000, 999999);

        $pending->forceFill([
            'otp_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(self::OTP_TTL_MINUTES),
            'attempts' => 0,
            'sent_at' => now(),
        ])->save();

        $mailSent = $this->deliverOtpEmail(
            $pending->email,
            (string) ($pending->payload['full_name'] ?? 'there'),
            $code,
            ['pending_id' => $pending->id]
        );

        return [
            'pending' => $pending,
            'mail_sent' => $mailSent,
        ];
    }

    /**
     * Verify a pending registration's 6-digit OTP and atomically create the verified User & role profile.
     *
     * @return array{status: 'verified'|'expired'|'locked'|'invalid'|'conflict', attempts_left: int, user: User|null, message: string|null}
     */
    public function verifyPendingRegistration(PendingRegistration $pending, string $code): array
    {
        $result = DB::transaction(function () use ($pending, $code): array {
            $locked = PendingRegistration::query()
                ->whereKey($pending->id)
                ->lockForUpdate()
                ->first();

            if (! $locked || $locked->isExpired()) {
                $locked?->delete();

                return ['status' => 'expired', 'attempts_left' => 0, 'user' => null, 'message' => null];
            }

            if (! Hash::check($code, $locked->otp_hash)) {
                $locked->increment('attempts');
                $attempts = (int) $locked->attempts;

                if ($attempts >= self::MAX_ATTEMPTS) {
                    $locked->delete();

                    return ['status' => 'locked', 'attempts_left' => 0, 'user' => null, 'message' => null];
                }

                return [
                    'status' => 'invalid',
                    'attempts_left' => max(0, self::MAX_ATTEMPTS - $attempts),
                    'user' => null,
                    'message' => null,
                ];
            }

            if (User::where('email', $locked->email)->exists()) {
                $locked->delete();

                return [
                    'status' => 'conflict',
                    'attempts_left' => 0,
                    'user' => null,
                    'message' => 'This email address has already been verified by another account. Please register again or sign in.',
                ];
            }

            if (filled($locked->phone) && User::where('phone', $locked->phone)->exists()) {
                $locked->delete();

                return [
                    'status' => 'conflict',
                    'attempts_left' => 0,
                    'user' => null,
                    'message' => 'This mobile number has already been verified by another account. Please register with another number or sign in.',
                ];
            }

            $payload = $locked->payload ?? [];
            $role = UserRole::from((string) ($payload['role'] ?? UserRole::STUDENT->value));

            $user = User::create([
                'full_name' => (string) $payload['full_name'],
                'email' => $locked->email,
                'phone' => $locked->phone,
                'password_hash' => (string) $payload['password_hash'],
                'role' => $role,
            ]);

            $user->forceFill(['email_verified_at' => now()])->save();

            if ($role === UserRole::STUDENT) {
                StudentProfile::create(['user_id' => $user->user_id]);
            } elseif ($role === UserRole::WORKER) {
                WorkerProfile::create(['user_id' => $user->user_id]);
            } elseif ($role === UserRole::TOURIST) {
                TouristProfile::create(['user_id' => $user->user_id]);
            } elseif ($role === UserRole::AGENCY) {
                Agency::create([
                    'user_id' => $user->user_id,
                    'agency_name' => (string) ($payload['agency_name'] ?? $payload['full_name']),
                    'whatsapp_no' => $locked->phone,
                    'phone_no' => $locked->phone,
                    'status' => AgencyStatus::PENDING,
                    'trust_score' => 0,
                ]);
            }

            $locked->delete();

            return [
                'status' => 'verified',
                'attempts_left' => 0,
                'user' => $user,
                'message' => null,
            ];
        });

        if ($result['status'] === 'verified' && $result['user']) {
            event(new Registered($result['user']));
        }

        return $result;
    }

    public function pendingCooldownRemainingSeconds(PendingRegistration $pending): int
    {
        return $this->calculateCooldown($pending->sent_at);
    }

    /**
     * Issue a fresh 6-digit OTP for an existing unverified User and attempt email delivery safely.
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

        $mailSent = $this->deliverOtpEmail($user->email, $user->full_name, $code, ['user_id' => $user->user_id]);

        return [
            'otp' => $otp,
            'mail_sent' => $mailSent,
        ];
    }

    /**
     * Verify a 6-digit OTP against an existing User's latest code, enforcing expiration and attempt limits.
     *
     * @return array{status: 'verified'|'missing'|'expired'|'locked'|'invalid', attempts_left: int}
     */
    public function verifyCode(User $user, string $code): array
    {
        return DB::transaction(function () use ($user, $code): array {
            $otp = EmailVerificationOtp::where('user_id', $user->user_id)
                ->latest('id')
                ->lockForUpdate()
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
                $attempts = (int) $otp->attempts;

                if ($attempts >= self::MAX_ATTEMPTS) {
                    EmailVerificationOtp::where('user_id', $user->user_id)->delete();

                    return ['status' => 'locked', 'attempts_left' => 0];
                }

                return [
                    'status' => 'invalid',
                    'attempts_left' => max(0, self::MAX_ATTEMPTS - $attempts),
                ];
            }

            $user->forceFill(['email_verified_at' => now()])->save();
            EmailVerificationOtp::where('user_id', $user->user_id)->delete();

            return ['status' => 'verified', 'attempts_left' => 0];
        });
    }

    public function cooldownRemainingSeconds(User $user): int
    {
        $latest = EmailVerificationOtp::where('user_id', $user->user_id)
            ->latest('id')
            ->first();

        return $this->calculateCooldown($latest?->sent_at);
    }

    public function hasActiveUnexpiredOtp(User $user): bool
    {
        return EmailVerificationOtp::where('user_id', $user->user_id)
            ->where('expires_at', '>', now())
            ->exists();
    }

    private function calculateCooldown(?CarbonInterface $sentAt): int
    {
        if (! $sentAt) {
            return 0;
        }

        $elapsed = max(0, now()->getTimestamp() - $sentAt->getTimestamp());

        return max(0, self::RESEND_COOLDOWN_SECONDS - $elapsed);
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function deliverOtpEmail(string $email, string $recipientName, string $code, array $context = []): bool
    {
        try {
            Mail::to($email)->send(new EmailVerificationOtpMail($recipientName, $code, self::OTP_TTL_MINUTES));

            return true;
        } catch (\Throwable $e) {
            Log::warning('Failed to send email verification OTP.', array_merge($context, [
                'email' => $email,
                'error' => $e->getMessage(),
            ]));

            return false;
        }
    }
}
