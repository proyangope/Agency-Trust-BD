<?php

namespace App\Providers;

use App\Models\Agency;
use App\Models\ConsultationLead;
use App\Models\Review;
use App\Models\User;
use App\Policies\AgencyPolicy;
use App\Policies\ConsultationLeadPolicy;
use App\Policies\ReviewPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        Gate::policy(Agency::class, AgencyPolicy::class);
        Gate::policy(ConsultationLead::class, ConsultationLeadPolicy::class);
        Gate::policy(Review::class, ReviewPolicy::class);

        Gate::define('access-admin-portal', fn (User $user): bool => $user->isAdmin());
        Gate::define('access-agency-portal', fn (User $user): bool => $user->isAgency());
        Gate::define('access-client-portal', fn (User $user): bool => $user->isClient());

        RateLimiter::for('login', function (Request $request): Limit {
            return Limit::perMinute(10)->by((string) $request->ip());
        });

        RateLimiter::for('admin-login', function (Request $request): array {
            return [
                Limit::perMinute(5)->by($request->ip() . '|' . strtolower((string) $request->input('email', ''))),
                Limit::perMinute(10)->by((string) $request->ip()),
            ];
        });

        RateLimiter::for('otp-verify', function (Request $request): Limit {
            return Limit::perMinute(10)->by((string) ($request->user()?->getAuthIdentifier() ?: $request->ip()));
        });

        RateLimiter::for('otp-resend', function (Request $request): Limit {
            return Limit::perMinute(6)->by((string) ($request->user()?->getAuthIdentifier() ?: $request->ip()));
        });

        RateLimiter::for('register', function (Request $request): Limit {
            return Limit::perMinute(10)->by((string) $request->ip());
        });

        RateLimiter::for('password-email', function (Request $request): array {
            return [
                Limit::perMinute(5)->by($request->ip() . '|' . strtolower((string) $request->input('email', ''))),
                Limit::perMinute(10)->by((string) $request->ip()),
            ];
        });

        RateLimiter::for('password-reset', function (Request $request): Limit {
            return Limit::perMinute(10)->by((string) $request->ip());
        });
    }
}
