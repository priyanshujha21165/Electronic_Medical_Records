<?php
namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::orderBy('price_monthly')->get();
        return view('superadmin.plans.index', compact('plans'));
    }

    public function create(){ return view('superadmin.plans.create'); }

    public function store(Request $req)
    {
        $data = $req->validate([
            'name'=>'required|unique:plans,name',
            'price_monthly'=>'required|numeric|min:0',
            'max_users'=>'required|integer|min:1',
            'features'=>'nullable|array',
            'is_active'=>'boolean'
        ]);
        Plan::create($data);
        return redirect()->route('superadmin.plans.index')->with('success','Plan created.');
    }

    public function edit(Plan $plan){ return view('superadmin.plans.edit', compact('plan')); }

    public function update(Request $req, Plan $plan)
    {
        $data = $req->validate([
            'name'=>'required|unique:plans,name,'.$plan->id,
            'price_monthly'=>'required|numeric|min:0',
            'max_users'=>'required|integer|min:1',
            'features'=>'nullable|array',
            'is_active'=>'boolean'
        ]);
        $plan->update($data);
        return back()->with('success','Plan updated.');
    }

    public function destroy(Plan $plan)
    {
        $plan->delete();
        return back()->with('success','Plan removed.');
    }
}
