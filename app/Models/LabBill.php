<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabBill extends Model
{
    protected $fillable = [
        'bill_no',
        'patient_id',
        'patient_name',
        'total_amount',
        'discount_amount',
        'net_amount',
        'status',
        'generated_by',
        'cancelled_by',
        'cancelled_at',
    ];

    protected $dates = ['cancelled_at'];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function items()
    {
        return $this->hasMany(LabBillItem::class);
    }

    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public function canceller()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }
}

