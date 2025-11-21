<?php
namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\{Client, Subscription, Plan, ActivityLog};
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    public function index(){ return redirect()->route('superadmin.dashboard'); }

    public function create()
    {
        $plans = Plan::where('is_active',true)->get();
        return view('superadmin.clients.create', compact('plans'));
    }

    public function store(Request $req)
    {
        $data = $req->validate([
            'client_code'=>'required|unique:clients,client_code',
            'name'=>'required',
            'vertical'=>['required', Rule::in(['Hospital','Pharmacy','Clinic','Both'])],
            'contact_person'=>'nullable','contact_email'=>'nullable|email','contact_phone'=>'nullable',
            'plan_id'=>'required|exists:plans,id',
            'start_date'=>'required|date','renewal_date'=>'required|date|after_or_equal:start_date'
        ]);

        $client = Client::create($req->only('client_code','name','vertical','contact_person','contact_email','contact_phone') + ['status'=>'ACTIVE']);
        Subscription::create([
            'client_id'=>$client->id,
            'plan_id'=>$data['plan_id'],
            'start_date'=>$data['start_date'],
            'renewal_date'=>$data['renewal_date'],
            'status'=>'ACTIVE'
        ]);

        ActivityLog::create(['client_id'=>$client->id,'user_id'=>auth()->id(),'action'=>'Client Created']);

        return redirect()->route('superadmin.dashboard')->with('success','Client created.');
    }

    public function edit(Client $client)
    {
        $plans = Plan::where('is_active',true)->get();
        return view('superadmin.clients.edit', compact('client','plans'));
    }

    public function update(Request $req, Client $client)
    {
        $data = $req->validate([
            'client_code'=>['required', Rule::unique('clients','client_code')->ignore($client->id)],
            'name'=>'required','vertical'=>['required', Rule::in(['Hospital','Pharmacy','Clinic','Both'])],
            'contact_person'=>'nullable','contact_email'=>'nullable|email','contact_phone'=>'nullable',
        ]);
        $client->update($data);
        ActivityLog::create(['client_id'=>$client->id,'user_id'=>auth()->id(),'action'=>'Client Updated']);
        return back()->with('success','Client updated.');
    }

    public function deactivate(Client $client)
    {
        $client->update(['status'=>'DEACTIVATED']);
        optional($client->subscription)->update(['status'=>'EXPIRED']);
        ActivityLog::create(['client_id'=>$client->id,'user_id'=>auth()->id(),'action'=>'Account Deactivated']);
        return back()->with('success','Client deactivated.');
    }

    public function reactivate(Client $client)
    {
        $client->update(['status'=>'ACTIVE']);
        ActivityLog::create(['client_id'=>$client->id,'user_id'=>auth()->id(),'action'=>'Account Reactivated']);
        return back()->with('success','Client reactivated.');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return back()->with('success','Client deleted.');
    }
}
