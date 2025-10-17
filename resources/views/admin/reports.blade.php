<?php
Route::middleware(['auth','role:Admin|Super Admin'])->get('/reports', function(){
    return view('admin.reports', [
        'patientCount' => \App\Models\Patient::count(),
        'todayRevenue' => \App\Models\Bill::whereDate('created_at', today())->sum('grand_total'),
        'topDoctors'   => \App\Models\Appointment::selectRaw('doctor_id, count(*) as c')->groupBy('doctor_id')->orderByDesc('c')->take(5)->get()
    ]);
})->name('admin.reports');
