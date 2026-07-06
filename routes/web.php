<?php

use Illuminate\Support\Facades\Route;
use App\Models\Member;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GymController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WorkoutPlanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RevenueController;
use App\Http\Controllers\LandingPageController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
// Serve the platform landing at the site root. Use the Platform landing controller
// so the public pages previously under `/platform` are available at top-level.
Route::get('/', [\App\Http\Controllers\Platform\LandingPageController::class, 'home']);

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'demo.mode'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:admin'])->group(function () {

    Route::resource('gyms', GymController::class);
    Route::resource('owners', OwnerController::class);

    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
});

Route::middleware(['auth','role:admin,owner'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/revenue', [RevenueController::class, 'index'])->name('revenue.index');
});

/*
|--------------------------------------------------------------------------
| ADMIN + OWNER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:admin,owner'])->group(function () {

    Route::resource('trainers', TrainerController::class);
    Route::resource('memberships', MembershipController::class);
    Route::resource('payments', PaymentController::class);

    // ✅ PAYMENT EXTRA FEATURES
    Route::get('/payments/{id}/pdf', [PaymentController::class, 'downloadPdf'])
        ->name('payments.pdf');

    Route::get('/payments/{id}/whatsapp', [PaymentController::class, 'whatsapp'])
        ->name('payments.whatsapp');

    // THIS IS YOUR RECEIPT PAGE (SHOW)
    Route::get('/payments/{id}/receipt', [PaymentController::class, 'show'])
        ->name('payments.show');
});

/*
|--------------------------------------------------------------------------
| ADMIN + OWNER + TRAINER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:admin,super_admin,owner,trainer'])->group(function () {

    Route::resource('members', MemberController::class);
    Route::resource('attendances', AttendanceController::class);

    // Full access (create/edit/delete) to workout plans: Admin, Owner, Trainer
    Route::get('/workout-plans/create', [WorkoutPlanController::class, 'create'])->name('workout-plans.create');
    Route::post('/workout-plans', [WorkoutPlanController::class, 'store'])->name('workout-plans.store');
    Route::get('/workout-plans/{workout_plan}/edit', [WorkoutPlanController::class, 'edit'])->name('workout-plans.edit');
    Route::put('/workout-plans/{workout_plan}', [WorkoutPlanController::class, 'update'])->name('workout-plans.update');
    Route::patch('/workout-plans/{workout_plan}', [WorkoutPlanController::class, 'update']);
    Route::delete('/workout-plans/{workout_plan}', [WorkoutPlanController::class, 'destroy'])->name('workout-plans.destroy');
});

/*
|--------------------------------------------------------------------------
| TRAINER DASHBOARD
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:trainer','demo.mode'])->group(function () {

    Route::get('/trainer/dashboard', function () {

        $membersCount = Member::count();

        return view('trainer.dashboard', compact('membersCount'));

    })->name('trainer.dashboard');
});

/*
|--------------------------------------------------------------------------
| OWNER DASHBOARD
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:owner','demo.mode'])->group(function () {

    Route::get('/owner/dashboard', fn() => view('owner.dashboard'))
        ->name('owner.dashboard');
});

/*
|--------------------------------------------------------------------------
| MEMBER DASHBOARD + EXPIRY CHECK
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:member', 'check.expiry', 'demo.mode'])->group(function () {

    Route::get('/member/dashboard', function () {
        return view('member.dashboard');
    })->name('member.dashboard');
});

/*
|--------------------------------------------------------------------------
| WORKOUT PLANS - VIEW ONLY (Admin, Owner, Trainer, Member)
|--------------------------------------------------------------------------
| Shared index/show routes so Members can view their own assigned plans.
| The controller itself scopes the data per role (all plans for Admin,
| gym-only plans for Owner/Trainer, own plans only for Member).
*/
Route::middleware(['auth','role:admin,super_admin,owner,trainer,member','check.expiry'])->group(function () {
    Route::get('/workout-plans', [WorkoutPlanController::class, 'index'])->name('workout-plans.index');
    Route::get('/workout-plans/{id}', [WorkoutPlanController::class, 'show'])->name('workout-plans.show');
});

/*
|--------------------------------------------------------------------------
| EXPIRED PAGE
|--------------------------------------------------------------------------
*/
Route::get('/member/expired', function () {
    return view('member.expired');
})->name('members.expired');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';