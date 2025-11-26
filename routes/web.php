<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\WeddingPageController;
use App\Http\Controllers\Admin\CoupleController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\HeroSectionController;
use App\Http\Controllers\Admin\IntroSectionController;
use App\Http\Controllers\Admin\RSVPController as AdminRSVPController;
use App\Http\Controllers\Admin\WeddingEventController;
use App\Http\Controllers\User\GalleryController as UserGalleryController;
use App\Http\Controllers\User\RSVPController as UserRSVPController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [WeddingPageController::class, 'index'])->name('wedding.index');
Route::post('/rsvp', [WeddingPageController::class, 'storeRsvp'])->name('wedding.rsvp.store');

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.hero.index');
    });
    
    Route::resource('hero', HeroSectionController::class);
    Route::resource('intro', IntroSectionController::class);
    Route::resource('couples', CoupleController::class);
    Route::resource('events', WeddingEventController::class);
    Route::resource('gallery', AdminGalleryController::class);
    Route::resource('footer', FooterController::class);
    Route::get('rsvp', [AdminRSVPController::class, 'index'])->name('rsvp.index');
});

// User Routes
Route::middleware(['auth', 'user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('user.gallery.index');
    });
    
    Route::resource('gallery', UserGalleryController::class);
    Route::get('rsvp', [UserRSVPController::class, 'index'])->name('rsvp.index');
});
