<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['patient_id','sold_at','subtotal','discount','total'];
    protected static function booted() {
        static::created(function ($sale) {
            foreach ($sale->items as $it) {
                $m = Medicine::find($it->medicine_id);
                if ($m) { $m->decrement('stock', $it->qty); }
            }
        });
    }
    public function items(){ return $this->hasMany(SaleItem::class); }
    public function patient(){ return $this->belongsTo(Patient::class); }
}

