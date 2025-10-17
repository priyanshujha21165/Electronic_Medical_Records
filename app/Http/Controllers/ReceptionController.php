<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Bill;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReceptionController extends Controller
{
    public function dashboard(Request $request)
    {
        // Base counts
        $totalPatients = Patient::count();
        $totalAppointments = Appointment::count();
        $totalBills = Bill::count();
        $totalRevenue = Bill::sum('final_amount');

        // Daily stats
        $todayPatients = Patient::whereDate('created_at', today())->count();
        $todayAppointments = Appointment::whereDate('scheduled_at', today())->count();
        $todayRevenue = Bill::whereDate('created_at', today())->sum('final_amount');

        // OPD vs Emergency (pie)
        $opdCount = Bill::where('section', 'OPD')->count();
        $emergencyCount = Bill::where('section', 'Emergency')->count();

        // 7-day chart
        $patientsChart = ['labels' => [], 'data' => []];
        $revenueChart = ['labels' => [], 'data' => []];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $patientsChart['labels'][] = $date->format('M d');
            $patientsChart['data'][] = Patient::whereDate('created_at', $date)->count();

            $revenueChart['labels'][] = $date->format('M d');
            $revenueChart['data'][] = Bill::whereDate('created_at', $date)->sum('final_amount');
        }

        // Optional filters for revenue analytics
        $filter = $request->input('filter', 'daily'); // daily | monthly | yearly
        if ($filter === 'monthly') {
            $revenues = Bill::selectRaw('MONTH(created_at) as period, SUM(final_amount) as total')
                ->groupBy('period')->pluck('total', 'period');
        } elseif ($filter === 'yearly') {
            $revenues = Bill::selectRaw('YEAR(created_at) as period, SUM(final_amount) as total')
                ->groupBy('period')->pluck('total', 'period');
        } else {
            $revenues = Bill::selectRaw('DATE(created_at) as period, SUM(final_amount) as total')
                ->groupBy('period')->pluck('total', 'period');
        }

        return view('reception.dashboard', compact(
            'totalPatients','totalAppointments','totalBills','totalRevenue',
            'todayPatients','todayAppointments','todayRevenue',
            'patientsChart','revenueChart','opdCount','emergencyCount',
            'revenues','filter'
        ));
    }
}
