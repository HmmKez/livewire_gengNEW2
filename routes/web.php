<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Laravel\Fortify\Features;
use App\Livewire\Unitra\PropertyPage;
use App\Livewire\Unitra\RoomPage;
use App\Livewire\Unitra\Welcome;
use App\Livewire\Unitra\CreateAsset;
use App\Livewire\Unitra\TenantProfile;
use App\Livewire\Unitra\PropertyRooms;
use App\Livewire\Unitra\AddRoom;
use Illuminate\Support\Facades\Route;
use App\Livewire\Unitra\RoomsList;
use App\Livewire\Unitra\RentersManager;

// Public routes (no authentication required)
Route::get('/', Welcome::class)->name('home');
Route::get('properties', PropertyPage::class)->name('unitra.propertypage');
Route::get('properties/{property}/rooms', PropertyRooms::class)->name('unitra.property.rooms');
Route::get('rooms', RoomsList::class)->name('unitra.rooms');
Route::get('room/{room}', RoomPage::class)->name('unitra.room');

// Protected routes (require authentication)
Route::middleware(['auth'])->group(function () {
    // Main Tenant Profile with sidebar dashboard (handles all profile features)
    Route::get('profile', TenantProfile::class)->name('unitra.profile');

    // Alternative routes for specific sections (optional - for direct access)
    Route::get('profile/dashboard', function() {
        return app(TenantProfile::class)->showSection('dashboard');
    })->name('unitra.profile.dashboard');

    Route::get('profile/create-asset', function() {
        return app(TenantProfile::class)->showSection('create-asset');
    })->name('unitra.profile.create-asset');

    Route::get('profile/my-properties', function() {
        return app(TenantProfile::class)->showSection('my-properties');
    })->name('unitra.profile.my-properties');

    Route::get('profile/renters', function() {
        return app(TenantProfile::class)->showSection('renters');
    })->name('unitra.profile.renters');

    // Property and Room Management (standalone routes if needed)
    Route::get('properties/{property}/add-room', AddRoom::class)->name('unitra.add.room');

    // Standalone renters manager route (optional - for direct access)
    Route::get('renters', RentersManager::class)->name('unitra.renters');

    // Original create asset route (keep for backward compatibility)
    Route::get('profile/create', CreateAsset::class)->name('unitra.createasset');

    // Dashboard redirect
    Route::redirect('dashboard', '/')
        ->middleware(['verified'])
        ->name('dashboard');
});

// Settings routes (already protected by auth)
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
