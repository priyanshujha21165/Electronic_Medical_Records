<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_code','name','vertical','contact_person','contact_email','contact_phone','status','account_manager_id'
    ];

    public function subscription()
    {
        return $this->hasOne(Subscription::class)->latestOfMany();
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function accountManager()
    {
        return $this->belongsTo(\App\Models\User::class, 'account_manager_id');
    }

    public function activities()
    {
        return $this->hasMany(ActivityLog::class);
    }
}
