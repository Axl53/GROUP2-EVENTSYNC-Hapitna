<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Http\Controllers\EventController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;

// Public routes - no login required (view only)
Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/events', [DashboardController::class, 'events'])->name('dashboard.events');
Route::get('/events/fetch', [EventController::class, 'fetch'])->name('events.fetch');

// Public read-only resources
Route::get('/admins', [AdminController::class, 'index'])->name('admins.index');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/activity_logs', [App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity_logs.index');
Route::get('/event_reports', [App\Http\Controllers\EventReportController::class, 'index'])->name('event_reports.index');
Route::get('/schedules', [App\Http\Controllers\ScheduleController::class, 'index'])->name('schedules.index');

// Protected routes - admin login required
Route::middleware(['auth:admin'])->group(function () {
    // Admin CRUD operations
    Route::get('/admins/create', [AdminController::class, 'create'])->name('admins.create');
    Route::post('/admins', [AdminController::class, 'store'])->name('admins.store');
    Route::get('/admins/{admin}/edit', [AdminController::class, 'edit'])->name('admins.edit');
    Route::put('/admins/{admin}', [AdminController::class, 'update'])->name('admins.update');
    Route::delete('/admins/{admin}', [AdminController::class, 'destroy'])->name('admins.destroy');

    // Category CRUD operations
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Department CRUD operations
    Route::get('/departments/create', [DepartmentController::class, 'create'])->name('departments.create');
    Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
    Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit'])->name('departments.edit');
    Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('departments.update');
    Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy');

    // Event CRUD operations
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');

    // Activity Log CRUD operations
    Route::get('/activity_logs/create', [App\Http\Controllers\ActivityLogController::class, 'create'])->name('activity_logs.create');
    Route::post('/activity_logs', [App\Http\Controllers\ActivityLogController::class, 'store'])->name('activity_logs.store');
    Route::get('/activity_logs/{activity_log}/edit', [App\Http\Controllers\ActivityLogController::class, 'edit'])->name('activity_logs.edit');
    Route::put('/activity_logs/{activity_log}', [App\Http\Controllers\ActivityLogController::class, 'update'])->name('activity_logs.update');
    Route::delete('/activity_logs/{activity_log}', [App\Http\Controllers\ActivityLogController::class, 'destroy'])->name('activity_logs.destroy');

    // Event Report CRUD operations
    Route::get('/event_reports/create', [App\Http\Controllers\EventReportController::class, 'create'])->name('event_reports.create');
    Route::post('/event_reports', [App\Http\Controllers\EventReportController::class, 'store'])->name('event_reports.store');
    Route::get('/event_reports/{event_report}/edit', [App\Http\Controllers\EventReportController::class, 'edit'])->name('event_reports.edit');
    Route::put('/event_reports/{event_report}', [App\Http\Controllers\EventReportController::class, 'update'])->name('event_reports.update');
    Route::delete('/event_reports/{event_report}', [App\Http\Controllers\EventReportController::class, 'destroy'])->name('event_reports.destroy');

    // Schedule CRUD operations
    Route::get('/schedules/create', [App\Http\Controllers\ScheduleController::class, 'create'])->name('schedules.create');
    Route::post('/schedules', [App\Http\Controllers\ScheduleController::class, 'store'])->name('schedules.store');
    Route::get('/schedules/{schedule}/edit', [App\Http\Controllers\ScheduleController::class, 'edit'])->name('schedules.edit');
    Route::put('/schedules/{schedule}', [App\Http\Controllers\ScheduleController::class, 'update'])->name('schedules.update');
    Route::delete('/schedules/{schedule}', [App\Http\Controllers\ScheduleController::class, 'destroy'])->name('schedules.destroy');

    Route::redirect('settings', 'settings/profile');
    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');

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

// Public detail routes (must be registered after protected create routes)
Route::get('/admins/{admin}', [AdminController::class, 'show'])->name('admins.show');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/departments/{department}', [DepartmentController::class, 'show'])->name('departments.show');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
Route::get('/activity_logs/{activity_log}', [App\Http\Controllers\ActivityLogController::class, 'show'])->name('activity_logs.show');
Route::get('/event_reports/{event_report}', [App\Http\Controllers\EventReportController::class, 'show'])->name('event_reports.show');
Route::get('/schedules/{schedule}', [App\Http\Controllers\ScheduleController::class, 'show'])->name('schedules.show');

// Debug route - test admin credentials
Route::get('/debug/admin-test', function () {
    $admin = \App\Models\Admin::where('email', 'admin@example.com')->first();

    if (!$admin) {
        return response()->json(['error' => 'Admin not found in database']);
    }

    return response()->json([
        'admin_found' => true,
        'admin_id' => $admin->id,
        'admin_email' => $admin->email,
        'admin_name' => $admin->name,
        'password_verification' => \Illuminate\Support\Facades\Hash::check('ChangeMe123!', $admin->password),
        'stored_hash' => $admin->password,
    ]);
});

// Debug route - test auth attempt
Route::get('/debug/auth-attempt', function () {
    $result = \Illuminate\Support\Facades\Auth::guard('admin')->attempt([
        'email' => 'admin@example.com',
        'password' => 'ChangeMe123!'
    ]);

    return response()->json([
        'auth_attempt_result' => $result,
        'admin_is_authenticated' => \Illuminate\Support\Facades\Auth::guard('admin')->check(),
        'authenticated_admin' => \Illuminate\Support\Facades\Auth::guard('admin')->user(),
    ]);
});

// Debug route - simulate Livewire login (GET with query params, local debug only)
use Illuminate\Http\Request;
Route::get('/debug/livewire-login', function (Request $request) {
    $email = $request->query('email');
    $password = $request->query('password');

    if (! $email || ! $password) {
        return response()->json(['error' => 'email and password query parameters required'], 422);
    }

    $attempt = \Illuminate\Support\Facades\Auth::guard('admin')->attempt([
        'email' => $email,
        'password' => $password,
    ]);

    if ($attempt) {
        session()->regenerate();
    }

    return response()->json([
        'attempt' => $attempt,
        'is_authenticated' => \Illuminate\Support\Facades\Auth::guard('admin')->check(),
        'user' => \Illuminate\Support\Facades\Auth::guard('admin')->user(),
    ]);
});

require __DIR__.'/auth.php';
