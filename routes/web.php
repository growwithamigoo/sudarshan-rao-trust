<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\InitiativeController;
use App\Http\Controllers\Admin\PageSectionController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\VolunteerController as AdminVolunteerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\VolunteerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/founder', [PageController::class, 'founder'])->name('founder');
Route::get('/initiatives', [PageController::class, 'initiatives'])->name('initiatives');
Route::get('/events', [PageController::class, 'events'])->name('events');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/donate', [PageController::class, 'donate'])->name('donate');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.submit');
Route::post('/volunteer', [VolunteerController::class, 'store'])->name('volunteer.submit');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /*
    | Protected Admin Routes
    */
    Route::middleware('auth')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Page Sections Editor (Dynamic Page Section Management)
        Route::get('/pages/{pageSlug?}', [PageSectionController::class, 'index'])->name('pages.index');
        Route::get('/pages/section/{id}/edit', [PageSectionController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/section/{id}', [PageSectionController::class, 'update'])->name('pages.update');

        // Entity CRUDs
        Route::resource('initiatives', InitiativeController::class);
        Route::resource('events', EventController::class);
        Route::resource('gallery', GalleryController::class)->only(['index', 'create', 'store', 'destroy']);
        Route::resource('testimonials', TestimonialController::class);

        // Inquiries & Submissions
        Route::resource('contacts', ContactMessageController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::resource('volunteers', AdminVolunteerController::class)->only(['index', 'show', 'update', 'destroy']);

        // Site Settings & Profile
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    });
});
