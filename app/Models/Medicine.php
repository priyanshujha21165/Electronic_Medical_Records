<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = ['name','generic_name','sku','batch_no','expiry_date','stock','mrp','purchase_price','sale_price','rack_location'];
    protected $casts = ['expiry_date' => 'date'];
}

