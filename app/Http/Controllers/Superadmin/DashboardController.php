<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalAdmins = User::role('Admin')->count();
        $totalReceptionists = User::role('Receptionist')->count();

        return view('superadmin.dashboard', compact('totalUsers', 'totalAdmins', 'totalReceptionists'));
    }
}
