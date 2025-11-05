<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = ['client_id','plan_id','start_date','renewal_date','status','notes'];
    protected $dates = ['start_date','renewal_date'];

    public function client(){ return $this->belongsTo(Client::class); }
    public function plan(){ return $this->belongsTo(Plan::class); }

    public function getDaysToRenewalAttribute()
    {
        return Carbon::now()->diffInDays(Carbon::parse($this->renewal_date), false);
    }
}

