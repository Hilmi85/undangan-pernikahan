<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InvitationController;
use App\Http\Controllers\Admin\InvitationMediaController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\ThemePricingController;
use App\Http\Controllers\PublicInvitationController;
use App\Http\Controllers\PublicThemeController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/tema')->name('home');

Route::get('/tema', [PublicThemeController::class, 'index'])->name('themes.index');
Route::get('/tema/{themeKey}/demo', [PublicThemeController::class, 'demo'])
    ->where('themeKey', '[A-Za-z0-9-]+')
    ->name('themes.demo');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/themes', [ThemeController::class, 'index'])->name('themes.index');
        Route::get('/themes/pricing', [ThemePricingController::class, 'edit'])->name('themes.pricing.edit');
        Route::put('/themes/pricing', [ThemePricingController::class, 'update'])->name('themes.pricing.update');

        Route::scopeBindings()->group(function () {
            Route::get('/invitations/{invitation}/media', [InvitationMediaController::class, 'index'])->name('invitations.media.index');
            Route::post('/invitations/{invitation}/media', [InvitationMediaController::class, 'store'])->name('invitations.media.store');
            Route::put('/invitations/{invitation}/media/{media}', [InvitationMediaController::class, 'update'])->name('invitations.media.update');
            Route::post('/invitations/{invitation}/media/{media}/move', [InvitationMediaController::class, 'move'])->name('invitations.media.move');
            Route::delete('/invitations/{invitation}/media/{media}', [InvitationMediaController::class, 'destroy'])->name('invitations.media.destroy');
        });

        Route::get('/invitations', [InvitationController::class, 'index'])->name('invitations.index');
        Route::get('/invitations/create', [InvitationController::class, 'create'])->name('invitations.create');
        Route::post('/invitations', [InvitationController::class, 'store'])->name('invitations.store');
        Route::get('/invitations/{invitation}/edit', [InvitationController::class, 'edit'])->name('invitations.edit');
        Route::put('/invitations/{invitation}', [InvitationController::class, 'update'])->name('invitations.update');
        Route::delete('/invitations/{invitation}', [InvitationController::class, 'destroy'])->name('invitations.destroy');
        Route::post('/invitations/{invitation}/publish', [InvitationController::class, 'publish'])->name('invitations.publish');
        Route::post('/invitations/{invitation}/unpublish', [InvitationController::class, 'unpublish'])->name('invitations.unpublish');
        Route::get('/invitations/{invitation}/preview', [InvitationController::class, 'preview'])->name('invitations.preview');
    });
});

Route::get('/{slug}', [PublicInvitationController::class, 'show'])
    ->where('slug', '[A-Za-z0-9_-]+')
    ->name('invitations.public');
