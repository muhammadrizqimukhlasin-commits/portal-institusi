<?php

use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::controller(PublicController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/profil', 'profile')->name('profile');
    Route::get('/program-studi', 'studyPrograms')->name('study-programs');
    Route::get('/fasilitas', 'facilities')->name('facilities');
    Route::get('/berita', 'newsIndex')->name('news.index');
    Route::get('/berita/{slug}', 'newsShow')->name('news.show');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)
        ->middleware('role:admin,editor')
        ->name('dashboard');

    Route::middleware('role:admin,editor')->group(function () {
        Route::resource('posts', PostController::class)->except('show');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('pages', PageController::class)->except('show');
        Route::resource('study-programs', StudyProgramController::class)->except('show');
        Route::resource('facilities', FacilityController::class)->except('show');
        Route::resource('hero-slides', HeroSlideController::class)->except('show');
        Route::resource('testimonials', TestimonialController::class)->except('show');
        Route::resource('site-links', SiteLinkController::class)->except('show');
        Route::resource('achievements', AchievementController::class)->except('show');
        Route::resource('users', UserController::class)->except('show');
    });
});
