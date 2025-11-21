<?php
namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\{Subscription, ActivityLog};
use Illuminate\Http\Request;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    public function approve(Subscription $subscription)
    {
        $subscription->update(['status'=>'ACTIVE']);
        $subscription->client->update(['status'=>'ACTIVE']);
        ActivityLog::create(['client_id'=>$subscription->client_id,'user_id'=>auth()->id(),'action'=>'Subscription Approved']);
        return back()->with('success','Subscription approved.');
    }

    public function renew(Request $req, Subscription $subscription)
    {
        $req->validate(['renewal_date'=>'required|date|after:today']);
        $subscription->update([
            'renewal_date'=>$req->renewal_date,
            'status'=>'ACTIVE'
        ]);
        ActivityLog::create(['client_id'=>$subscription->client_id,'user_id'=>auth()->id(),'action'=>'Subscription Renewed','meta'=>['renewal_date'=>$subscription->renewal_date]]);
        return back()->with('success','Subscription renewed.');
    }
}
