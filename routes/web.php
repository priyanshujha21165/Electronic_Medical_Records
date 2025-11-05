<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\ReceptionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\SuperAdminController;

/*
|--------------------------------------------------------------------------
| Web Routes — MedicalHmr
|--------------------------------------------------------------------------
| Handles dashboards and modules for Receptionist, Admin, and Super Admin
|--------------------------------------------------------------------------
*/

// 🏠 Root URL redirects based on role
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// 🖥️ Unified role-based dashboard redirect
Route::get('/dashboard', function () {
    $user = Auth::user();

    if (!$user) {
        return redirect()->route('login');
    }

    if ($user->hasRole('Receptionist')) {
        return redirect()->route('reception.dashboard');
    }

    if ($user->hasRole('Admin')) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->hasRole('Super Admin')) {
        return redirect()->route('superadmin.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// 👤 Profile management (for all authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// 💁 Reception Module (Receptionist + Admin + Super Admin)
Route::middleware(['auth', 'role:Receptionist|Admin|Super Admin'])
    ->prefix('reception')
    ->name('reception.')
    ->group(function () {

        // 🩺 Patients
        Route::resource('patients', PatientController::class)
            ->only(['index', 'create', 'store', 'show']);

        // 📅 Appointments
        // 📅 Appointments
    Route::get('appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('appointments/{appointment}/edit', [AppointmentController::class, 'edit'])->name('appointments.edit');
    Route::put('appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
    Route::delete('appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');


        // 💳 Billing
        Route::get('bills', [BillController::class, 'index'])->name('bills.index');
        Route::get('bills/create', [BillController::class, 'create'])->name('bills.create');
        Route::post('bills', [BillController::class, 'store'])->name('bills.store');
        Route::get('bills/{bill}', [BillController::class, 'show'])->name('bills.show');

        // 🧭 Reception Dashboard
        Route::get('/dashboard', [ReceptionController::class, 'dashboard'])->name('dashboard');
    });


// 🧑‍💼 Admin Module (Admin + Super Admin)
Route::middleware(['auth', 'role:Admin|Super Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // 📊 Admin Dashboard (now handled by Admin\DashboardController)
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // 🩺 Doctor Management (Admin\Admin\DoctorController)
        Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
        Route::get('/doctors/create', [DoctorController::class, 'create'])->name('doctors.create');
        Route::post('/doctors', [DoctorController::class, 'store'])->name('doctors.store');
        Route::get('/doctors/{doctor}/edit', [DoctorController::class, 'edit'])->name('doctors.edit');
        Route::put('/doctors/{doctor}', [DoctorController::class, 'update'])->name('doctors.update');
        Route::delete('/doctors/{doctor}', [DoctorController::class, 'destroy'])->name('doctors.destroy');
    });


// 👑 Super Admin Module
// 👑 Super Admin Module
Route::middleware(['auth', 'role:Super Admin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        // 🏠 Super Admin Dashboard
        Route::get('/', [\App\Http\Controllers\SuperAdmin\DashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/dashboard', [\App\Http\Controllers\SuperAdmin\DashboardController::class, 'index'])
            ->name('dashboard.redirect'); // optional alias

        // 🧍‍♂️ Client Management
        Route::resource('clients', \App\Http\Controllers\SuperAdmin\ClientController::class)->except(['show']);
        Route::post('clients/{client}/deactivate', [\App\Http\Controllers\SuperAdmin\ClientController::class, 'deactivate'])
            ->name('clients.deactivate');
        Route::post('clients/{client}/reactivate', [\App\Http\Controllers\SuperAdmin\ClientController::class, 'reactivate'])
            ->name('clients.reactivate');

        // 💳 Subscription Actions
        Route::post('subscriptions/{subscription}/approve', [\App\Http\Controllers\SuperAdmin\SubscriptionController::class, 'approve'])
            ->name('subscriptions.approve');
        Route::post('subscriptions/{subscription}/renew', [\App\Http\Controllers\SuperAdmin\SubscriptionController::class, 'renew'])
            ->name('subscriptions.renew');

        // 📦 Plan Management
        Route::resource('plans', \App\Http\Controllers\SuperAdmin\PlanController::class)->except(['show']);
    });




// 🔐 Authentication (Breeze / Jetstream)
require __DIR__ . '/auth.php';
