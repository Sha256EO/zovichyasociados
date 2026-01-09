<?php

use App\Livewire\Admin\AppointmentManager;
use App\Livewire\Admin\LeadDashboard; // <-- Importamos el componente del Dashboard Admin
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

// --- CONTEXTO PÚBLICO (Landing Page) ---
Route::get('/', function () {
    return view('welcome');
})->name('home');


// --- CONTEXTO PRIVADO (Administración / Abogado) ---
// Todo lo que esté aquí requiere Login ('auth')
Route::middleware(['auth', 'verified'])->group(function () {

    // 1. DASHBOARD ADMINISTRATIVO
    // Apuntamos directamente al componente Livewire que creamos.
    // El abogado accederá escribiendo manualment: zovichyasociados.com/dashboard
    Route::get('dashboard', LeadDashboard::class)->name('dashboard');
    Route::get('turnos', AppointmentManager::class)->name('turnos');

    // 2. CONFIGURACIÓN DE CUENTA (Settings)
    // Mantenemos la estructura que ya tenías para perfil, pass, etc.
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
