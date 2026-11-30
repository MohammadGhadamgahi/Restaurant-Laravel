<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rest extends Model
{
    protected $fillable = ['foodName','price'];
    public function orders()
    {
        return $this->hasMany(orders::class,'rest_id');
    }
    use HasFactory;
}
