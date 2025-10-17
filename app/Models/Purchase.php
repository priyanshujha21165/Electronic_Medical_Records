<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = ['vendor_id','purchased_on','total'];
    protected static function booted() {
        static::created(function ($purchase) {
            foreach ($purchase->items as $it) {
                $m = Medicine::find($it->medicine_id);
                if ($m) { $m->increment('stock', $it->qty); }
            }
        });
    }
    public function items(){ return $this->hasMany(PurchaseItem::class); }
    public function vendor(){ return $this->belongsTo(Vendor::class); }
}

