<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = ['name','price_monthly','max_users','features','is_active'];
    protected $casts = ['features'=>'array', 'is_active'=>'boolean'];
}

