<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalController;
use App\Models\Agency;
use App\Models\Review;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $agencies = Agency::where('status', 'APPROVED')->latest()->take(6)->get();
    $reviews = Review::where('status', 'APPROVED')->with(['agency', 'client'])->latest()->take(3)->get();

    return view('welcome', compact('agencies', 'reviews'));
})->name('home');

Route::get('/agencies', [PortalController::class, 'directory'])->name('agencies.index');

Route::get('/privacy-policy', function () {
    return view('pages.policy', [
        'eyebrow' => 'Legal and data protection',
        'title' => SiteSetting::value('privacy_title', 'Privacy Policy'),
        'content' => SiteSetting::value('privacy_content', ''),
    ]);
})->name('privacy');

Route::get('/terms-of-service', function () {
    return view('pages.policy', [
        'eyebrow' => 'Platform terms',
        'title' => SiteSetting::value('terms_title', 'Terms of Service'),
        'content' => SiteSetting::value('terms_content', ''),
    ]);
})->name('terms');

Route::get('/scam-reporting', function () {
    return view('pages.policy', [
        'eyebrow' => 'Safety and compliance',
        'title' => SiteSetting::value('scam_title', 'Scam Reporting'),
        'content' => SiteSetting::value('scam_content', ''),
    ]);
})->name('scam-reporting');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/admin/login', [AuthController::class, 'adminLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [PortalController::class, 'profile'])->name('profile');
    Route::post('/profile/student', [PortalController::class, 'updateStudentProfile'])->name('profile.student');
    Route::post('/profile/worker', [PortalController::class, 'updateWorkerProfile'])->name('profile.worker');
    Route::get('/my-requests', [PortalController::class, 'myRequests'])->name('my-requests');
    Route::get('/saved', [PortalController::class, 'saved'])->name('saved');
    Route::post('/agency/{agency}/consult', [PortalController::class, 'requestConsultation'])->name('consultation.request');
    Route::post('/agency/{agency}/save', [PortalController::class, 'toggleSaved'])->name('agency.save');
    Route::post('/agency/{agency}/review', [PortalController::class, 'submitReview'])->name('agency.review');
    Route::post('/agency/{agency}/report', [PortalController::class, 'submitReport'])->name('agency.report');

    Route::middleware('role:AGENCY')->group(function () {
        Route::get('/agency/dashboard', [PortalController::class, 'agencyDashboard'])->name('agency.dashboard');
        Route::get('/agency/profile', [PortalController::class, 'agencyProfileEdit'])->name('agency.profile');
        Route::post('/agency/profile', [PortalController::class, 'updateAgencyProfile']);
        Route::get('/agency/leads', [PortalController::class, 'agencyLeads'])->name('agency.leads');
        Route::post('/agency/leads/{lead}/status', [PortalController::class, 'updateLeadStatus'])->name('agency.leads.status');
        Route::get('/agency/reviews', [PortalController::class, 'agencyReviews'])->name('agency.reviews');
        Route::post('/agency/reviews/{review}/reply', [PortalController::class, 'replyToReview'])->name('agency.reviews.reply');
    });

    Route::middleware('role:ADMIN')->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/admin/verifications', [AdminController::class, 'verifications'])->name('admin.verifications');
        Route::post('/admin/agencies/{agency}/approve', [AdminController::class, 'approveAgency'])->name('admin.agencies.approve');
        Route::post('/admin/agencies/{agency}/reject', [AdminController::class, 'rejectAgency'])->name('admin.agencies.reject');
        Route::get('/admin/reviews', [AdminController::class, 'reviews'])->name('admin.reviews');
        Route::post('/admin/reviews/{review}/approve', [AdminController::class, 'approveReview'])->name('admin.reviews.approve');
        Route::post('/admin/reviews/{review}/reject', [AdminController::class, 'rejectReview'])->name('admin.reviews.reject');
        Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');
        Route::post('/admin/reports/{report}/deduct', [AdminController::class, 'deductTrust'])->name('admin.reports.deduct');
        Route::post('/admin/agencies/{agency}/suspend', [AdminController::class, 'suspendAgency'])->name('admin.agencies.suspend');
        Route::post('/admin/agencies/{agency}/blacklist', [AdminController::class, 'blacklistAgency'])->name('admin.agencies.blacklist');
        Route::get('/admin/documents/{type}/{id}', [AdminController::class, 'document'])->name('admin.documents.show');
        Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
        Route::post('/admin/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
    });
});

Route::get('/agency/{agency:slug}', [PortalController::class, 'agencyProfile'])->name('agencies.show');
