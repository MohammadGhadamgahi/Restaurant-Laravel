<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class karbars extends Model
{
    protected $fillable = ['name','phone','address'];

    public function orders()
    {
        return $this->hasMany(orders::class,'karbars_id');
    }
    use HasFactory;
}
