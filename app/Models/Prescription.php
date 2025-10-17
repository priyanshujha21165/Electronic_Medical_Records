<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $fillable = ['appointment_id','doctor_id','patient_id','remarks'];
    public function items(){ return $this->hasMany(PrescriptionItem::class); }
    public function patient(){ return $this->belongsTo(Patient::class); }
    public function doctor(){ return $this->belongsTo(User::class,'doctor_id'); }
}
