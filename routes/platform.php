<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Platform\LandingPageController;
use App\Http\Controllers\Platform\RegistrationController;
use App\Http\Controllers\Platform\DemoController;
use App\Http\Controllers\Platform\PlatformDashboardController;

Route::prefix('platform')->name('platform.')->group(function () {
    Route::get('/', [LandingPageController::class, 'home'])->name('home');
    Route::get('/features', [LandingPageController::class, 'features'])->name('features');
    Route::get('/pricing', [LandingPageController::class, 'pricing'])->name('pricing');
    Route::get('/about', [LandingPageController::class, 'about'])->name('about');
    Route::get('/contact', [LandingPageController::class, 'contact'])->name('contact');
    Route::get('/faq', [LandingPageController::class, 'faq'])->name('faq');
    Route::get('/login', [LandingPageController::class, 'login'])->name('login');

    // Platform Customer Portal
    Route::middleware(['auth', 'demo.mode'])->group(function () {
        Route::get('/dashboard', [PlatformDashboardController::class, 'index'])->name('dashboard');
        Route::post('/gyms/{gym}/launch', [PlatformDashboardController::class, 'launchGym'])->name('gyms.launch');
    });

    Route::get('/register', [RegistrationController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegistrationController::class, 'register'])->name('register.store');

    // Legacy onboarding URLs kept for backward compatibility with existing links/tests.
    Route::get('/register-gym', [RegistrationController::class, 'showRegistrationForm']);
    Route::post('/register-gym', [RegistrationController::class, 'register']);
    Route::get('/choose-subscription', [RegistrationController::class, 'chooseSubscription'])->name('choose-subscription');
    Route::post('/choose-subscription', [RegistrationController::class, 'submitSubscription'])->name('choose-subscription.store');
    Route::get('/onboarding/complete', [RegistrationController::class, 'complete'])->name('onboarding.complete');

    Route::get('/demo-login', [DemoController::class, 'login'])->name('demo-login');
    Route::match(['get', 'post'], '/demo-login/owner', [DemoController::class, 'loginOwner'])->name('demo-login.owner');
    Route::match(['get', 'post'], '/demo-login/trainer', [DemoController::class, 'loginTrainer'])->name('demo-login.trainer');
    Route::match(['get', 'post'], '/demo-login/member', [DemoController::class, 'loginMember'])->name('demo-login.member');
});
