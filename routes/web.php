<?php

use App\Http\Controllers\AlumniNetworkController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\CheckAlumniSession;
use App\Http\Middleware\EnsureVerifiedAlumni;
use Illuminate\Support\Facades\Route;

// Route Public & Autentikasi SSO (Wajib akun Portal Program)
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::get('/login', [AuthController::class, 'showLoginForm']);
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/sso/callback', [AuthController::class, 'ssoCallback'])->name('sso.callback');
Route::get('/sso/auth', [AuthController::class, 'ssoCallback']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Sync (dapat diakses oleh user yang baru login SSO untuk cek ulang status alumni)
Route::middleware([CheckAlumniSession::class])->group(function () {
    Route::post('/sync-session', [AuthController::class, 'syncSession'])->name('session.sync');
});

// Route Terproteksi Alumni Impact Network (Wajib Alumni Terverifikasi / Punya Piagam atau Admin)
Route::middleware([CheckAlumniSession::class, EnsureVerifiedAlumni::class])->group(function () {
    Route::get('/dashboard', [AlumniNetworkController::class, 'dashboard'])->name('dashboard');
    Route::post('/profile/update', [AlumniNetworkController::class, 'updateProfile'])->name('profile.update');

    // Home Feed & Articles
    Route::get('/feed', [AlumniNetworkController::class, 'feed'])->name('network.feed');
    Route::post('/feed', [AlumniNetworkController::class, 'storePost'])->name('network.feed.store');
    Route::post('/feed/{post}/like', [AlumniNetworkController::class, 'toggleLike'])->name('network.feed.like');
    Route::post('/feed/{post}/comment', [AlumniNetworkController::class, 'storeComment'])->name('network.feed.comment');

    // Interactive National Impact Map
    Route::get('/impact-map', [AlumniNetworkController::class, 'impactMap'])->name('network.impact-map');
    Route::post('/impact-map/report', [AlumniNetworkController::class, 'storeImpactReport'])->name('network.impact-map.store');

    // Alumni Directory & Public Portfolio & Follow
    Route::get('/directory', [AlumniNetworkController::class, 'directory'])->name('network.directory');
    Route::get('/alumni/{alumni}', [AlumniNetworkController::class, 'showPortfolio'])->name('network.portfolio');
    Route::post('/alumni/{alumni}/follow', [AlumniNetworkController::class, 'toggleFollow'])->name('network.follow');

    // Collaboration & Opportunity Center
    Route::get('/opportunities', [AlumniNetworkController::class, 'opportunities'])->name('network.opportunities');
    Route::post('/opportunities', [AlumniNetworkController::class, 'storeOpportunity'])->name('network.opportunities.store');

    // Regional & Thematic Chapters
    Route::get('/chapters', [AlumniNetworkController::class, 'chapters'])->name('network.chapters');
    Route::post('/chapters/{chapter}/toggle', [AlumniNetworkController::class, 'toggleChapter'])->name('network.chapters.toggle');

    // Knowledge & Publication Hub
    Route::get('/knowledge', [AlumniNetworkController::class, 'knowledge'])->name('network.knowledge');

    // Admin Verification, Moderation, Warnings & Super Admin Platform Management
    Route::get('/admin/impact', [AlumniNetworkController::class, 'adminVerification'])->name('network.admin');
    Route::post('/admin/impact/{report}/verify', [AlumniNetworkController::class, 'verifyReport'])->name('network.admin.verify');
    Route::post('/admin/posts/{post}/moderate', [AlumniNetworkController::class, 'moderatePost'])->name('network.admin.post.moderate');
    Route::post('/admin/alumni/{alumni}/warn', [AlumniNetworkController::class, 'warnAlumni'])->name('network.admin.alumni.warn');
    Route::post('/admin/alumni/{alumni}/status', [AlumniNetworkController::class, 'updateMembershipStatus'])->name('network.admin.alumni.status');
});
