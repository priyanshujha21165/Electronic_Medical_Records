<?php

namespace App\Http\Controllers\Admin;
use App\Models\LabTest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Bill;
use App\Models\Doctor;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:Admin|Super Admin']);
    }

    public function index()
    {
        $totalPatients     = Patient::count();
        $totalDoctors      = Doctor::count();
        $totalAppointments = Appointment::count();
        $totalRevenue      = Bill::sum('final_amount');

        $todayPatients     = Patient::whereDate('created_at', today())->count();
        $todayAppointments = Appointment::whereDate('created_at', today())->count();
        $todayRevenue      = Bill::whereDate('billing_date', today())->sum('final_amount');
         $labTestsCount = LabTest::count(); 
        $recentBills = Bill::latest()->take(30)->get([
            'bill_no', 'patient_name', 'doctor_name', 'final_amount', 'billing_date', 'payment_mode', 'section'
        ]);

        return view('admin.dashboard', compact(
            'totalPatients', 'totalDoctors', 'totalAppointments', 'totalRevenue',
            'todayPatients', 'todayAppointments', 'todayRevenue', 'recentBills','labTestsCount' 
        ));
    }
}
