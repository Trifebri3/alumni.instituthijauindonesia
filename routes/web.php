<?php

use App\Http\Controllers\AlumniNetworkController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicGalleryController;
use App\Http\Middleware\CheckAlumniSession;
use App\Http\Middleware\EnsureVerifiedAlumni;
use Illuminate\Support\Facades\Route;

// Public Alumni Impact Gallery (No login required)
Route::get('/', [PublicGalleryController::class, 'home'])->name('public.home');
Route::get('/explore', [PublicGalleryController::class, 'explore'])->name('public.explore');
Route::get('/stories', [PublicGalleryController::class, 'collection'])->defaults('section', 'stories')->name('public.stories');
Route::get('/activities', [PublicGalleryController::class, 'collection'])->defaults('section', 'activities')->name('public.activities');
Route::get('/achievements', [PublicGalleryController::class, 'collection'])->defaults('section', 'achievements')->name('public.achievements');
Route::get('/projects', [PublicGalleryController::class, 'collection'])->defaults('section', 'projects')->name('public.projects');
Route::get('/showcase/{post}', [PublicGalleryController::class, 'showPost'])->name('public.post.show');
Route::get('/impact-map', [AlumniNetworkController::class, 'impactMap'])->name('network.impact-map');

// Autentikasi SSO (Wajib akun Portal Program)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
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

    // Interactive National Impact Map (Submit laporan tetap wajib login alumni terverifikasi)
    Route::post('/impact-map/report', [AlumniNetworkController::class, 'storeImpactReport'])->name('network.impact-map.store');

    // Alumni Directory & Follow
    Route::get('/directory', [AlumniNetworkController::class, 'directory'])->name('network.directory');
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
    Route::post('/admin/alumni/{alumni}/featured', [AlumniNetworkController::class, 'toggleFeaturedAlumni'])->name('network.admin.alumni.featured');
    Route::post('/admin/posts/{post}/featured', [AlumniNetworkController::class, 'toggleFeaturedPost'])->name('network.admin.post.featured');
    Route::post('/admin/alumni/sync-program', [AlumniNetworkController::class, 'syncFromProgram'])->name('network.admin.alumni.sync');
});

// Public Alumni Portfolio (slug or numeric ID, placed after protected /alumni/{alumni}/follow)
Route::get('/alumni/{slug}', [PublicGalleryController::class, 'profile'])->name('public.profile');
