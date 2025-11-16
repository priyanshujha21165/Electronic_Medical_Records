<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabBillItem extends Model
{
    protected $fillable = [
        'lab_bill_id',
        'lab_test_id',
        'test_name',
        'test_price',
        'quantity',
        'line_total',
    ];

    public function bill()
    {
        return $this->belongsTo(LabBill::class, 'lab_bill_id');
    }

    public function test()
    {
        return $this->belongsTo(LabTest::class, 'lab_test_id');
    }
}

