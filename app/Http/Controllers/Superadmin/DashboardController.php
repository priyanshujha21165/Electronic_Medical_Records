<?php
namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\{Client, Subscription, ActivityLog};
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $activeClients = Client::where('status','ACTIVE')->count();
        $pendingApprovals = Subscription::where('status','PENDING_APPROVAL')->count();
        $upcomingRenewals = Subscription::whereDate('renewal_date','<=',Carbon::now()->addDays(30))
                              ->whereIn('status',['ACTIVE','RENEWAL_DUE'])->count();
        $deactivationRequests = Subscription::where('status','DEACTIVATION_REQUESTED')->count();

        $queue = Subscription::with(['client','plan'])
                ->whereIn('status',['PENDING_APPROVAL','RENEWAL_DUE','DEACTIVATION_REQUESTED'])
                ->orderByRaw("FIELD(status,'PENDING_APPROVAL','RENEWAL_DUE','DEACTIVATION_REQUESTED')")
                ->latest()->limit(10)->get();

        $clients = Client::with(['subscription.plan'])->latest()->paginate(10);

        $activities = ActivityLog::with(['client','user'])->latest()->limit(8)->get();

        // Tiny dataset for chart (renewals next 6 months)
        $chartData = Subscription::selectRaw('DATE_FORMAT(renewal_date, "%Y-%m") m, COUNT(*) c')
            ->whereDate('renewal_date','>=',now()->startOfMonth())
            ->groupBy('m')->orderBy('m')->get();

        return view('superadmin.dashboard', compact(
            'activeClients','pendingApprovals','upcomingRenewals','deactivationRequests',
            'queue','clients','activities','chartData'
        ));
    }
}
