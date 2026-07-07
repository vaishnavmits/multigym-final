<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Platform\PlatformDashboardController;
use App\Http\Controllers\Platform\PlatformAuthController;
use App\Http\Controllers\Platform\Admin\PlatformAdminController;

Route::prefix('platform')->name('platform.')->group(function () {
    Route::get('/', function () {
        if (auth()->check() && auth()->user()->role === 'super_admin') {
            return redirect()->route('platform.dashboard');
        }

        return redirect()->route('platform.login');
    })->name('index');

    Route::get('/login', [PlatformAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [PlatformAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [PlatformAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'super_admin'])->group(function () {
        Route::get('/dashboard', [PlatformAdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/gyms', [PlatformAdminController::class, 'gyms'])->name('gyms');
        Route::get('/gyms/create', [PlatformAdminController::class, 'createGym'])->name('gyms.create');
        Route::post('/gyms', [PlatformAdminController::class, 'storeGym'])->name('gyms.store');
        Route::get('/gyms/{gym}', [PlatformAdminController::class, 'showGym'])->name('gyms.show');
        Route::get('/gyms/{gym}/edit', [PlatformAdminController::class, 'editGym'])->name('gyms.edit');
        Route::put('/gyms/{gym}', [PlatformAdminController::class, 'updateGym'])->name('gyms.update');
        Route::post('/gyms/{gym}/toggle-status', [PlatformAdminController::class, 'toggleGymStatus'])->name('gyms.toggle-status');
        Route::delete('/gyms/{gym}', [PlatformAdminController::class, 'destroyGym'])->name('gyms.destroy');

        Route::get('/plans', [PlatformAdminController::class, 'plans'])->name('plans');
        Route::get('/plans/create', [PlatformAdminController::class, 'createPlan'])->name('plans.create');
        Route::post('/plans', [PlatformAdminController::class, 'storePlan'])->name('plans.store');
        Route::get('/plans/{plan}/edit', [PlatformAdminController::class, 'editPlan'])->name('plans.edit');
        Route::put('/plans/{plan}', [PlatformAdminController::class, 'updatePlan'])->name('plans.update');
        Route::delete('/plans/{plan}', [PlatformAdminController::class, 'destroyPlan'])->name('plans.destroy');

        Route::get('/subscriptions', [PlatformAdminController::class, 'subscriptions'])->name('subscriptions');
        Route::get('/users', [PlatformAdminController::class, 'users'])->name('users');
        Route::get('/settings', [PlatformAdminController::class, 'settings'])->name('settings');
        Route::get('/reports', [PlatformAdminController::class, 'reports'])->name('reports');
    });

    Route::middleware(['auth', 'demo.mode'])->group(function () {
        Route::post('/gyms/{gym}/launch', [PlatformDashboardController::class, 'launchGym'])->name('gyms.launch');
    });
});
