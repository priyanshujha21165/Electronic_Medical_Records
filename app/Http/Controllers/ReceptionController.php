<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Bill;
use Carbon\Carbon;

class ReceptionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:Receptionist|Admin|Super Admin']);
    }

    public function dashboard()
    {
        $today = Carbon::today();

        // Top stats
        $totalPatients     = Patient::count();
        $totalAppointments = Appointment::count();
        $totalRevenue      = Bill::sum('final_amount');

        $todayPatients     = Patient::whereDate('created_at', $today)->count();
        $todayAppointments = Appointment::whereDate('scheduled_at', $today)->count();
        $todayRevenue      = Bill::whereDate('billing_date', $today)->sum('final_amount');

        // Tables
        $recentPatients = Patient::latest()->take(5)->get();

        $todayAppointmentsList = Appointment::with(['patient', 'doctor'])
            ->whereDate('scheduled_at', $today)
            ->orderBy('scheduled_at')
            ->take(5)
            ->get();

        $recentBills = Bill::orderByDesc('billing_date')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('reception.dashboard', compact(
            'totalPatients',
            'totalAppointments',
            'totalRevenue',
            'todayPatients',
            'todayAppointments',
            'todayRevenue',
            'recentPatients',
            'todayAppointmentsList',
            'recentBills'
        ));
    }
}
