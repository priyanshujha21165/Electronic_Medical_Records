<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = ['client_id','user_id','action','meta'];
    protected $casts = ['meta'=>'array'];

    public function client(){ return $this->belongsTo(Client::class); }
    public function user(){ return $this->belongsTo(\App\Models\User::class); }
}
