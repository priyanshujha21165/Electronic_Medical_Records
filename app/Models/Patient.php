<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $primaryKey = 'patient_id';
    public $incrementing = false; // important since PK is string
    protected $keyType = 'string';

    protected $fillable = [
        'patient_id',
        'first_name',
        'last_name',
        'email',
        'contact',
        'address',
        'dob',
        'gender',
    ];
    public function getRouteKeyName()
{
    return 'patient_id';
}

}
