<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\ReceptionController;
use App\Http\Controllers\Reception\LabBillController;

// Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\LabTestController;

// Super Admin
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\ClientController as SAClientController;
use App\Http\Controllers\SuperAdmin\SubscriptionController as SASubscriptionController;
use App\Http\Controllers\SuperAdmin\PlanController as SAPlanController;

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


        //  Route::get('lab-bills', [LabBillController::class, 'index'])->name('lab-bills.index');
        // Route::get('lab-bills/create', [LabBillController::class, 'create'])->name('lab-bills.create');
        // Route::post('lab-bills', [LabBillController::class, 'store'])->name('lab-bills.store');
        // Route::get('lab-bills/{labBill}', [LabBillController::class, 'show'])->name('lab-bills.show');

        // // Cancel bill
        // Route::post('lab-bills/{labBill}/cancel', [LabBillController::class, 'cancel'])->name('lab-bills.cancel');
           // LAB BILLS
         Route::get('lab-bills/find-patient', [LabBillController::class, 'findPatient'])
            ->name('lab-bills.find-patient');

        Route::resource('lab-bills', LabBillController::class)
            ->only(['index', 'create', 'store', 'show']);
        Route::get('/dashboard', [ReceptionController::class, 'dashboard'])->name('dashboard');
    });


// 🧑‍💼 Admin Module (Admin + Super Admin)
Route::middleware(['auth', 'role:Admin|Super Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // 📊 Admin Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
  Route::resource('lab-tests', LabTestController::class)->except(['show']);
        // 🩺 Doctor Management
        Route::resource('doctors', DoctorController::class)->except(['show']);
        // Generates:
        // admin.doctors.index   GET    /admin/doctors
        // admin.doctors.create  GET    /admin/doctors/create
        // admin.doctors.store   POST   /admin/doctors
        // admin.doctors.edit    GET    /admin/doctors/{doctor}/edit
        // admin.doctors.update  PUT    /admin/doctors/{doctor}
        // admin.doctors.destroy DELETE /admin/doctors/{doctor}
    });


// 👑 Super Admin Module
Route::middleware(['auth', 'role:Super Admin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        // 🏠 Super Admin Dashboard
        Route::get('/', [SuperAdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard.redirect'); // optional alias

        // 🧍‍♂️ Client Management
        Route::resource('clients', SAClientController::class)->except(['show']);
        Route::post('clients/{client}/deactivate', [SAClientController::class, 'deactivate'])->name('clients.deactivate');
        Route::post('clients/{client}/reactivate', [SAClientController::class, 'reactivate'])->name('clients.reactivate');

        // 💳 Subscription Actions
        Route::post('subscriptions/{subscription}/approve', [SASubscriptionController::class, 'approve'])->name('subscriptions.approve');
        Route::post('subscriptions/{subscription}/renew', [SASubscriptionController::class, 'renew'])->name('subscriptions.renew');

        // 📦 Plan Management
        Route::resource('plans', SAPlanController::class)->except(['show']);
    });


// 🔐 Authentication (Breeze / Jetstream)
require __DIR__ . '/auth.php';
