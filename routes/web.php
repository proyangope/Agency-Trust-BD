<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\Admin\ReviewModerationController as AdminReviewModerationController;
use App\Http\Controllers\Admin\ScamReportController as AdminScamReportController;
use App\Http\Controllers\Admin\VerificationController as AdminVerificationController;
use App\Http\Controllers\Agency\DashboardController as AgencyDashboardController;
use App\Http\Controllers\Agency\LeadController as AgencyLeadController;
use App\Http\Controllers\Agency\ProfileController as AgencyProfileController;
use App\Http\Controllers\Agency\ReviewController as AgencyReviewController;
use App\Http\Controllers\Auth\AdminSessionController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Client\BookmarkController;
use App\Http\Controllers\Client\ConsultationController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\Client\ProfileController as ClientProfileController;
use App\Http\Controllers\Client\ReviewController as ClientReviewController;
use App\Http\Controllers\Client\ScamReportController as ClientScamReportController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Discovery Routes (No Login Required)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/agencies', [PublicController::class, 'directory'])->name('agencies.index');
Route::get('/reviews', [PublicController::class, 'reviews'])->name('reviews.index');
Route::get('/reviews/write', [PublicController::class, 'writeReviewPrompt'])->name('reviews.write');

Route::get('/about', [PublicController::class, 'about'])->name('pages.about');
Route::get('/contact', [PublicController::class, 'contact'])->name('pages.contact');
Route::get('/privacy', [PublicController::class, 'privacy'])->name('pages.privacy');
Route::get('/terms', [PublicController::class, 'terms'])->name('pages.terms');
Route::get('/faq', [PublicController::class, 'faq'])->name('pages.faq');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');

/*
|--------------------------------------------------------------------------
| Authentication Routes (Student, Worker, Agency) + Private Admin Login
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:register')
        ->name('register.store');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:password-email')
        ->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->middleware('throttle:password-reset')
        ->name('password.store');

    // Private Admin Login Route (No Public Admin Sign-Up)
    Route::get('/admin/login', [AdminSessionController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [AdminSessionController::class, 'store'])
        ->middleware('throttle:admin-login')
        ->name('admin.login.store');
});

Route::get('/verify-email', [EmailVerificationController::class, 'show'])->name('verification.notice');
Route::post('/verify-email', [EmailVerificationController::class, 'verify'])
    ->middleware('throttle:otp-verify')
    ->name('verification.verify');
Route::post('/verify-email/resend', [EmailVerificationController::class, 'resend'])
    ->middleware('throttle:otp-resend')
    ->name('verification.send');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', [ClientDashboardController::class, 'index'])
    ->middleware(['auth', 'ensure.email.verified'])
    ->name('client.dashboard');

/*
|--------------------------------------------------------------------------
| Client Portal Routes (STUDENT, WORKER & TOURIST)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'ensure.email.verified', 'role:STUDENT,WORKER,TOURIST'])->group(function (): void {
    Route::get('/profile', [ClientProfileController::class, 'edit'])->name('client.profile.edit');
    Route::put('/profile', [ClientProfileController::class, 'update'])->name('client.profile.update');

    Route::get('/my-requests', [ConsultationController::class, 'index'])->name('client.requests.index');
    Route::post('/agencies/{agency}/consult', [ConsultationController::class, 'store'])->whereNumber('agency')->name('client.consult.store');

    Route::get('/saved', [BookmarkController::class, 'index'])->name('client.saved.index');
    Route::post('/agencies/{agency}/bookmark', [BookmarkController::class, 'toggle'])->whereNumber('agency')->name('client.bookmark.toggle');

    Route::post('/agencies/{agency}/reviews', [ClientReviewController::class, 'store'])->whereNumber('agency')->name('client.reviews.store');
    Route::post('/agencies/{agency}/scam-reports', [ClientScamReportController::class, 'store'])->whereNumber('agency')->name('client.reports.store');
});

/*
|--------------------------------------------------------------------------
| Agency Portal Routes (AGENCY)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'ensure.email.verified', 'role:AGENCY'])
    ->prefix('agency')
    ->name('agency.')
    ->group(function (): void {
        Route::get('/dashboard', [AgencyDashboardController::class, 'index'])->name('dashboard');
        Route::post('/notifications/mark-read', [AgencyDashboardController::class, 'markNotificationsRead'])->name('notifications.read');

        Route::get('/profile', [AgencyProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [AgencyProfileController::class, 'update'])->name('profile.update');

        Route::get('/leads', [AgencyLeadController::class, 'index'])->name('leads.index');
        Route::get('/leads/{lead}', [AgencyLeadController::class, 'show'])->whereNumber('lead')->name('leads.show');
        Route::patch('/leads/{lead}/status', [AgencyLeadController::class, 'updateStatus'])->whereNumber('lead')->name('leads.status');

        Route::get('/reviews', [AgencyReviewController::class, 'index'])->name('reviews.index');
        Route::post('/reviews/{review}/reply', [AgencyReviewController::class, 'reply'])->whereNumber('review')->name('reviews.reply');
    });

/*
|--------------------------------------------------------------------------
| Public Agency Profile Route (Numeric constraint avoids /agency/* collisions)
|--------------------------------------------------------------------------
*/
Route::get('/agency/{agency}', [PublicController::class, 'show'])
    ->whereNumber('agency')
    ->name('agencies.show');

/*
|--------------------------------------------------------------------------
| Admin Gatekeeper Portal Routes (ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'ensure.email.verified', 'role:ADMIN'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/verifications', [AdminVerificationController::class, 'index'])->name('verifications.index');
        Route::post('/verifications/{agency}/approve', [AdminVerificationController::class, 'approve'])->whereNumber('agency')->name('verifications.approve');
        Route::post('/verifications/{agency}/reject', [AdminVerificationController::class, 'reject'])->whereNumber('agency')->name('verifications.reject');

        Route::get('/reviews', [AdminReviewModerationController::class, 'index'])->name('reviews.index');
        Route::post('/reviews/{review}/approve', [AdminReviewModerationController::class, 'approve'])->whereNumber('review')->name('reviews.approve');
        Route::post('/reviews/{review}/reject', [AdminReviewModerationController::class, 'reject'])->whereNumber('review')->name('reviews.reject');

        Route::get('/reports', [AdminScamReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/{scamReport}/action', [AdminScamReportController::class, 'takeAction'])->whereNumber('scamReport')->name('reports.action');

        Route::get('/audit-log', [AdminDashboardController::class, 'auditLog'])->name('audit-log.index');

        // Private Admin-Only Document & Evidence Viewer
        Route::get('/documents/{type}/{id}/{field}', [AdminDocumentController::class, 'show'])
            ->whereIn('type', ['agency', 'review', 'report'])
            ->whereNumber('id')
            ->name('documents.show');
    });
