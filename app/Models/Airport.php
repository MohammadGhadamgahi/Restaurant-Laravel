<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Airport extends Model
{
    protected $fillable = ['plane_id','name_khalaban','mabda','maghsad'];
    use HasFactory;
}
